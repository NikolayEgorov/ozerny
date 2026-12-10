<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property string $name
 */
class Role extends Model
{
    public static function getTableName(): string
    {
        return 'roles';
    }

    /*********************** Columns **********************/
    public static function getNameColumn(): string
    {
        return 'name';
    }
    /******************************************************/

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }
}
