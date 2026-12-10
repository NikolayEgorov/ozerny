<?php

use App\Services\Migration;
use App\Models\Claim as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function migrationUp(Blueprint $table): void
    {
        $table->unsignedTinyInteger(Model::getSumColumn());
        $table->string('title');
        $table->text('description')->nullable();
        $table->unsignedBigInteger('fundraising_id')->nullable();
        $table->date(Model::getDateColumn());
    }
};
