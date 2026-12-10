<?php

use App\Services\Migration;
use App\Models\Balance as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function getModel(): Model
    {
        return parent::getModel();
    }
    protected function migrationUp(Blueprint $table): void
    {
        $table->integer(Model::getSumColumn());
        $table->date(Model::getDateColumn());
    }
};
