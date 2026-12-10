<?php

use App\Services\Migration;
use App\Models\Role as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function migrationUp(Blueprint $table): void
    {
        $table->string('name', 50);
        $table->string('description');

        $table->unique('name');
    }
};
