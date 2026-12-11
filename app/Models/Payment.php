<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $sum
 * @property int $fundraising_id
 * @property int $house_id
 * @property CarbonInterface $date
 */
class Payment extends Model
{
    public static function getTableName(): string
    {
        return 'payments';
    }

    /******************** Columns ************************/
    public static function getSumColumn(): string
    {
        return 'sum';
    }
    public static function getFundraisingIdColumn(): string
    {
        return 'fundraising_id';
    }
    public static function getHouseIdColumn(): string
    {
        return 'house_id';
    }
    public static function getDateColumn(): string
    {
        return 'date';
    }
    /*****************************************************/

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }
    public function fundraising(): BelongsTo
    {
        return $this->belongsTo(Fundraising::class);
    }
    protected function castss(): array
    {
        return [ self::getDateColumn() => 'datetime'];
    }
    public static function add(int $sum, int $fundraising_id, int $house_id): self|null
    {
        $self = new self;

        $self->sum = $sum;
        $self->date = now();
        $self->house_id = $house_id;
        $self->fundraising_id = $fundraising_id;

        $status = $self->save();
        if(! $status) return null;

        $status = Fundraising::getById($self->fundraising_id)->updateSum($self->sum);
        if(! $status) return null;

        return Balance::calculate($self->sum) ? $self : null;
    }
    public static function fullSum(CarbonInterface $dateStart, CarbonInterface $dateEnd): int
    {
        return self::query()->whereBetween(self::UPDATED_AT, [$dateStart->toDateString(), $dateEnd->toDateString()])->sum(self::getSumColumn());
    }
}
