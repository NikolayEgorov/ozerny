<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $sum
 * @property string $title
 * @property string $description
 * @property int $fundraising_id
 * @property Carbon $date
 */
class Claim extends Model
{
    public static function getTableName(): string
    {
        return 'claims';
    }

    /*************** Columns ************************/
    public static function getSumColumn(): string
    {
        return 'sum';
    }
    public static function getTitleColumn(): string
    {
        return 'title';
    }
    public static function getDescriptionColumn(): string
    {
        return 'description';
    }
    public static function getFundraisingIdColumn(): string
    {
        return 'fundraising_id';
    }
    public static function getDateColumn(): string
    {
        return 'date';
    }
    /************************************************/

    protected function castss(): array
    {
        return [ self::getDateColumn() => 'date'];
    }

    public function fundraising(): BelongsTo
    {
        return $this->belongsTo(Fundraising::class);
    }
    public static function fullSum(CarbonInterface $dateStart, CarbonInterface $dateEnd): int
    {
        return self::query()->whereBetween(self::UPDATED_AT, [$dateStart, $dateEnd])->sum(self::getSumColumn());
    }
    public static function pay(int $sum, string $title, int $fundraising_id = 0, string $description = null): bool
    {
        $self = new self;
        $self->sum = $sum;
        $self->title = $title;
        $self->description = $description;

        if($fundraising_id) $self->fundraising_id = $fundraising_id;
        if(! $self->date) $self->date = now();

        $status = $self->save();
        if(!$status) return false;

        return Balance::calculate(-$sum);
    }
}
