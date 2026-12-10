<?php

namespace App\Models;

class Permission extends Model
{
    public static function getTableName(): string
    {
        return 'permissions';
    }
}
