<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $house_id
 * @property string $description
 * @property CarbonInterface $start
 * @property CarbonInterface $end
 * @property int $working_time
 *
 * @property House $house
 */
class Generator extends Model
{
    public static function getTableName(): string
    {
        return 'generators';
    }

    /***************** Columns *****************/
    public static function getHouseIdColumn(): string
    {
        return 'house_id';
    }
    public static function getDescriptionColumn(): string
    {
        return 'description';
    }
    public static function getStartColumn(): string
    {
        return 'start';
    }
    public static function getEndColumn(): string
    {
        return 'end';
    }
    public static function getWorkingTimeColumn(): string
    {
        return 'working_time';
    }


    /************** Mutators *******************/
    protected function castss(): array
    {
        return [
            self::getStartColumn() => 'datetime',
            self::getEndColumn() => 'datetime'
        ];
    }
    /*******************************************/

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class);
    }
}
