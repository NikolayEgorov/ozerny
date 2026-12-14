<?php

use App\Services\Migration;
use App\Models\Payment as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function migrationUp(Blueprint $table): void
    {
        $table->unsignedSmallInteger('sum');
        $table->unsignedBigInteger('house_id');
        $table->unsignedBigInteger('fundraising_id');
        $table->dateTime('date');
        $table->dateTime('deleted_at')->nullable();
    }
};
