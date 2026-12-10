<?php

namespace App\Models;

/**
 * @property string $title
 * @property string $description
 */
class Permission extends Model
{
    public static function getTableName(): string
    {
        return 'permissions';
    }

    public static function getTitleColumn(): string
    {
        return 'title';
    }
}
