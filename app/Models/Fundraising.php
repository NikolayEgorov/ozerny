<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;

/**
 * @property boolean $status
 * @property int $sum
 * @property int $current_sum
 */
class Fundraising extends Model
{
    public static function getTableName(): string
    {
        return 'fundraising';
    }

    /************** Columns *******************/
    public static function getSumColumn(): string
    {
        return 'sum';
    }
    public static function getStatusColumn(): string
    {
        return 'status';
    }
    /******************************************/

    /**
     * @return Collection|self[]
     */
    public static function active(): Collection
    {
        return self::query()->where(self::getStatusColumn(), 0)->get();
    }
    public static function getById(int $id): self
    {
        return self::query()->find($id);
    }
    public function updateSum(int $sum): bool
    {
        $this->current_sum += $sum;
        if($this->sum <= $this->current_sum) {
            $this->status = 1;
        }

        return $this->save();
    }
}
