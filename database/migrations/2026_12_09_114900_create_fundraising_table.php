<?php

use App\Services\Migration;
use App\Models\Fundraising as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function migrationUp(Blueprint $table): void
    {
        $table->string(Model::getTitleColumn(), 100);
        $table->text(Model::getDescriptionColumn())->nullable();
        $table->integer(Model::getSumColumn());
        $table->integer('current_sum')->default(0);
        $table->unsignedTinyInteger(Model::getStatusColumn())->default(false);
        $table->unsignedTinyInteger(Model::getIsMonthlyColumn())->default(false);
    }
};
