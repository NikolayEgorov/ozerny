<?php

namespace App\Models;

abstract class Model extends \Illuminate\Database\Eloquent\Model
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table = static::getTableName();
    }

    abstract public static function getTableName(): string;
}
