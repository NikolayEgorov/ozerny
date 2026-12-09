<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_verify'])]
#[Hidden(['password', 'remember_token'])]

/**
 * @property string $name
 * @property string $email
 * @property string $password
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_verify' => 'boolean',
            'password' => 'hashed'
        ];
    }

    public static function getUsernameColumn(): string
    {
        return 'email';
    }
    public static function getPasswordColumn(): string
    {
        return 'password';
    }

    public static function getById(int $id): self
    {
        return self::query()->find($id);
    }
    public static function isActive(string $login): bool
    {
        return self::query()->where(self::getUsernameColumn(), $login)->exists();
    }
}
