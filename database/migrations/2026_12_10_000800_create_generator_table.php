<?php

use App\Services\Migration;
use App\Models\Generator as Model;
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
        $table->unsignedBigInteger($this->getModel()::getHouseIdColumn());
        $table->text($this->getModel()::getDescriptionColumn())->nullable();
        $table->dateTime($this->getModel()::getStartColumn());
        $table->dateTime($this->getModel()::getEndColumn())->nullable();
        $table->unsignedSmallInteger($this->getModel()::getWorkingTimeColumn());
    }
};
