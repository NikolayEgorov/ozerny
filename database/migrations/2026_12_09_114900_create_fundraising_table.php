<?php

use App\Services\Migration;
use App\Models\Fundraising as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function migrationUp(Blueprint $table): void
    {
        $table->string('title', 100);
        $table->text('description')->nullable();
        $table->integer('sum');
        $table->integer('current_sum')->default(0);
        $table->unsignedTinyInteger(Model::getStatusColumn())->default(false);
        $table->unsignedTinyInteger(Model::getIsMonthlyColumn())->default(false);
    }
};
