<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;

/**
 * @property string $title
 * @property string $description
 * @property boolean $status
 * @property int $sum
 * @property int $current_sum
 * @property bool $is_monthly
 */
class Fundraising extends Model
{
    public static function getTableName(): string
    {
        return 'fundraising';
    }

    /************** Columns *******************/
    public static function getTitleColumn(): string
    {
        return 'title';
    }
    public static function getDescriptionColumn(): string
    {
        return 'description';
    }
    public static function getSumColumn(): string
    {
        return 'sum';
    }
    public static function getStatusColumn(): string
    {
        return 'status';
    }
    public static function getIsMonthlyColumn(): string
    {
        return 'is_monthly';
    }
    /******************************************/

    protected function castss(): array
    {
        return [ self::getIsMonthlyColumn() => 'boolean', self::getStatusColumn() => 'boolean' ];
    }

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
    public static function monthlyExists(): bool
    {
        return self::query()->where(self::CREATED_AT, now()->startOfMonth()->toDateString())
            ->where(self::getIsMonthlyColumn(), 1)->exists();
    }
    public static function createMonthly(): void
    {
        $self = new self;

        $self->is_monthly = true;
        $self->sum = 300 * House::query()->count();
        $self->description = __('Щомісячний збір');
        $self->title = __('Щомісячний збір') . ' ' . now()->format('m-Y');
        $self->save();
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
