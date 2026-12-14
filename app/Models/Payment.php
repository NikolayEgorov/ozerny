<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $sum
 * @property int $fundraising_id
 * @property int $house_id
 * @property CarbonInterface $date
 * @property CarbonInterface $deleted_at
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
    public static function getDeletedAtColumn(): string
    {
        return 'deleted_at';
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
        return [ self::getDateColumn() => 'datetime', self::getDeletedAtColumn() => 'datetime' ];
    }
    public static function query(): Builder
    {
        return parent::query()->whereNull('deleted_at');
    }
    public static function getById($id): self
    {
        return self::query()->find($id);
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
    public function selfRemove(): bool
    {
        $this->deleted_at = now();
        $status = $this->save();

        if(! $status) return false;

        $status = Fundraising::getById($this->fundraising_id)->updateSum(-($this->sum));
        if(! $status) return false;

        return Balance::calculate(-($this->sum));
    }
    public static function fullSum(CarbonInterface $dateStart, CarbonInterface $dateEnd): int
    {
        return self::query()->whereBetween(self::UPDATED_AT, [$dateStart->toDateString(), $dateEnd->toDateString()])->sum(self::getSumColumn());
    }
}
