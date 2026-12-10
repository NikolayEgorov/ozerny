<?php

namespace App\Models;

use Carbon\CarbonInterface;

/**
 * @property int $sum
 * @property CarbonInterface $date
 */
class Balance extends Model
{
    public static function getTableName(): string
    {
        return 'balances';
    }

    /*************** Columns ********************/
    public static function getSumColumn(): string
    {
        return 'sum';
    }
    public static function getDateColumn(): string
    {
        return 'date';
    }
    /********************************************/

    protected function castss(): array
    {
        return [ self::getDateColumn() => 'date'];
    }

    public static function calculate(int $sum): bool
    {
        $current = self::current();

        $self = new self;
        $self->date = now();
        $self->sum = $current + $sum;

        return $self->save();
    }
    public static function current(): int
    {
        return self::query()->orderByDesc(self::getPrimaryKey())->first()->sum;
    }
}
