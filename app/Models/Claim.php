<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Carbon $date
 */
class Claim extends Model
{
    public static function getTableName(): string
    {
        return 'claims';
    }

    /*************** Columns ************************/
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
}
