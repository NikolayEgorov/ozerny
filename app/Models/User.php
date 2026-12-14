<?php

namespace App\Models;

use App\Enums\RolesEnum;
use Database\Factories\UserFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'email', 'password', 'is_verify'])]
#[Hidden(['password', 'remember_token'])]

/**
 * @property int $id
 * @property string $name
 * @property string $surname
 * @property string $middle_name
 * @property string $email
 * @property int $house_id
 * @property string $phone
 * @property string $password
 * @property bool $is_verify
 *
 * @property string $full_name
 *
 * @property House $house
 * @property Collection|Role[] $roles
 * @property Collection|Permission[] $permissions
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function __construct(array $attributes = [])
    {
        $this->table = self::getTableName();
        parent::__construct($attributes);
    }

    public static function getTableName(): string
    {
        return 'users';
    }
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

    /**************** Columns *********************/
    public static function getNameColumn(): string
    {
        return 'name';
    }
    public static function getSurnameColumn(): string
    {
        return 'surname';
    }
    public static function getMiddleNameColumn(): string
    {
        return 'middle_name';
    }
    public static function getUsernameColumn(): string
    {
        return 'email';
    }
    public static function getHouseIdColumn(): string
    {
        return 'house_id';
    }
    public static function getPhoneColumn(): string
    {
        return 'phone';
    }
    public static function getPasswordColumn(): string
    {
        return 'password';
    }
    public static function getIsVerifyColumn(): string
    {
        return 'is_verify';
    }

    /******************** Mutators *******************/
    public function getFullNameAttribute(): string
    {
        $name = $this->surname . ' ' . $this->name;
        if($this->middle_name) $name .= ' ' . $this->middle_name;

        return $name;
    }
    public function getPermissionsAttribute(): Collection
    {
        return $this->permissions()->get();
    }
    /*************************************************/

    public static function getById(int $id): self
    {
        return self::query()->find($id);
    }

    /** @return Collection|self[] */
    public static function active(): Collection
    {
        return self::query()->where(self::getIsVerifyColumn(), true)->get();
    }
    public function isActive(): bool
    {
        return boolval($this->is_verify);
    }
    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }
    public function permissions(): Builder
    {
        return Permission::query()->select(Permission::getTableName() . '.*')
            ->join('permission_role', Permission::getTableName() . '.id', '=', 'permission_role.permission_id')
            ->join(Role::getTableName(),  'roles.id', '=', 'permission_role.role_id')
            ->join('role_user',  'role_user.role_id', '=', 'roles.id')
            ->where('role_user.user_id', $this->id);
    }
    public function can($abilities = '', $arguments = []): bool
    {
        if($this->roles()->where(Role::getNameColumn(), RolesEnum::ADMIN)->exists()) {
            return true;
        }

        if(! $abilities) return false;

        if(! is_array($abilities)) $abilities = [$abilities];
        return $this->permissions()->whereIn(Permission::getTitleColumn(), $abilities)->exists();
    }
}
