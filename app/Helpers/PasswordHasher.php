<?php

namespace App\Helpers;

/**
 * PHP replica of SIKMP Android PasswordHasher.kt
 * Algorithm: SHA-256(salt_bytes + password_UTF8_bytes) → Base64
 *
 * MUST produce identical output to the Kotlin version:
 *   val digest = MessageDigest.getInstance("SHA-256")
 *   digest.update(salt)                               // salt bytes first
 *   val bytes = digest.digest(password.toByteArray(Charsets.UTF_8))
 *   Base64.encodeToString(bytes, Base64.NO_WRAP)
 */
class PasswordHasher
{
    /**
     * Generate a 16-byte random salt, returned as Base64 (no padding line-wrap).
     */
    public static function generateSalt(): string
    {
        $bytes = random_bytes(16);
        return base64_encode($bytes);
    }

    /**
     * Hash a password with the given Base64-encoded salt.
     * Replicates: SHA-256( decode(saltBase64) + password_UTF8 ) → Base64
     */
    public static function hash(string $password, string $saltBase64): string
    {
        $saltBytes = base64_decode($saltBase64, true);
        $passwordBytes = $password; // PHP strings are already byte sequences (UTF-8)

        // SHA-256: update with salt first, then digest password
        $ctx = hash_init('sha256');
        hash_update($ctx, $saltBytes);
        hash_update($ctx, $passwordBytes);
        $hashBytes = hash_final($ctx, true); // true = raw binary

        return base64_encode($hashBytes);
    }

    /**
     * Verify a password against a stored hash and salt.
     */
    public static function verify(string $password, string $saltBase64, string $expectedHashBase64): bool
    {
        return hash_equals($expectedHashBase64, self::hash($password, $saltBase64));
    }
}
