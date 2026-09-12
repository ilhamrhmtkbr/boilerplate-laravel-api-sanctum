<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * User Eloquent Model — uses Laravel Sanctum HasApiTokens.
 *
 * Migration additions needed:
 *   $table->string('google_sub')->nullable()->unique();
 *   $table->string('avatar')->nullable();
 *
 * Also run:
 *   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
 *   php artisan migrate   (creates personal_access_tokens table)
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_sub',
        'avatar',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];
}
