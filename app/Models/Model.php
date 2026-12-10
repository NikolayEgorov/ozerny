<?php

namespace App\Models;

/**
 * @property int $id
 */
abstract class Model extends \Illuminate\Database\Eloquent\Model
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table = static::getTableName();
        $this->primaryKey = static::getPrimaryKey();
    }

    abstract public static function getTableName(): string;
    public static function getPrimaryKey(): string
    {
        return 'id';
    }

    protected function casts(): array
    {
        return array_merge(parent::casts(), $this->castss());
    }
    protected function castss(): array
    {
        return [];
    }
}
