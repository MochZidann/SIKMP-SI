<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class FirebaseService
{
    protected static function getAccessToken()
    {
        return Cache::remember('firebase_access_token', 3000, function () {
            $path = storage_path('app/firebase-service-account.json');
            if (!file_exists($path)) {
                Log::error("Firebase service account file not found at: {$path}");
                return null;
            }

            $serviceAccount = json_decode(file_get_contents($path), true);
            $privateKey = $serviceAccount['private_key'];
            $clientEmail = $serviceAccount['client_email'];

            $now = time();
            $header = json_encode(['alg' => 'RS256', 'typ' => 'JWT']);
            $claim = json_encode([
                'iss' => $clientEmail,
                'scope' => 'https://www.googleapis.com/auth/datastore',
                'aud' => 'https://oauth2.googleapis.com/token',
                'exp' => $now + 3600,
                'iat' => $now
            ]);

            $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
            $base64UrlClaim = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($claim));

            $signatureInput = $base64UrlHeader . "." . $base64UrlClaim;
            $signature = '';
            
            if (!openssl_sign($signatureInput, $signature, $privateKey, 'SHA256')) {
                Log::error("Failed to sign JWT with openssl_sign for Firebase");
                return null;
            }

            $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
            $jwt = $signatureInput . "." . $base64UrlSignature;

            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]);

            if ($response->failed()) {
                Log::error("Failed to fetch Firebase access token: " . $response->body());
                return null;
            }

            return $response->json('access_token');
        });
    }

    public static function syncUser(User $user)
    {
        if (app()->environment('testing')) {
            return true;
        }

        $token = self::getAccessToken();
        if (!$token) {
            Log::error("Cannot sync user {$user->username}: Access token is unavailable");
            return false;
        }

        $projectId = 'kopdes-jajar';
        $url = "https://firestore.googleapis.com/v1/projects/{$projectId}/databases/(default)/documents/users/{$user->username}";

        $fields = [
            'id' => ['integerValue' => (string)($user->id ?? 0)],
            'name' => ['stringValue' => (string)$user->name],
            'username' => ['stringValue' => (string)$user->username],
            'passwordHash' => ['stringValue' => (string)$user->passwordHash],
            'salt' => ['stringValue' => (string)$user->salt],
            'role' => ['stringValue' => (string)$user->role],
            'isActive' => ['booleanValue' => (bool)$user->isActive],
            'needsPasswordReset' => ['booleanValue' => (bool)$user->needsPasswordReset],
            'createdAtEpochMs' => ['integerValue' => (string)($user->createdAtEpochMs ?? (int)(microtime(true) * 1000))],
            'updatedAt' => ['integerValue' => (string)(int)(microtime(true) * 1000)],
        ];

        $payload = [
            'fields' => $fields
        ];

        $response = Http::withToken($token)->patch($url, $payload);

        if ($response->failed()) {
            Log::error("Failed to sync user {$user->username} to Firestore: " . $response->body());
            return false;
        }

        Log::info("Successfully synced user {$user->username} to Firestore");
        return true;
    }

    public static function deleteUser(string $username)
    {
        if (app()->environment('testing')) {
            return true;
        }

        $token = self::getAccessToken();
        if (!$token) {
            Log::error("Cannot delete user {$username}: Access token is unavailable");
            return false;
        }

        $projectId = 'kopdes-jajar';
        $url = "https://firestore.googleapis.com/v1/projects/{$projectId}/databases/(default)/documents/users/{$username}";

        $response = Http::withToken($token)->delete($url);

        if ($response->failed() && $response->status() !== 404) {
            Log::error("Failed to delete user {$username} from Firestore: " . $response->body());
            return false;
        }

        Log::info("Successfully deleted user {$username} from Firestore");
        return true;
    }
}
