<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Collection|User[] $hosts
 */
class House extends Model
{
    public static function getTableName(): string
    {
        return 'houses';
    }

    /** @return Collection|self[] */
    public static function all($columns = ['*'])
    {
        return parent::all($columns);
    }
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
    public function hosts(): HasMany
    {
        return $this->hasMany(User::class);
    }
    public static function getById(int $id): self
    {
        return self::query()->find($id);
    }
}
