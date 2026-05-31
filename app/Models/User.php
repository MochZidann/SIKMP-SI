<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Menghubungkan ke tabel 'users' (huruf kecil) di database
    protected $table = 'users';

    /**
     * Kolom yang boleh diisi (Mass Assignment).
     * Sesuaikan persis dengan KoperasiDbHelper.kt
     */
    protected $fillable = [
        'name',
        'username',
        'passwordHash',
        'salt',
        'role',
        'isActive',
        'needsPasswordReset',
        'createdAtEpochMs',
    ];

    /**
     * Kolom yang disembunyikan saat data dikonversi ke JSON (Keamanan)
     */
    protected $hidden = [
        'passwordHash',
        'salt',
    ];
}