<?php

use App\Services\Migration;
use App\Models\Group as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function migrationUp(Blueprint $table): void
    {
        $table->string('name', 50);
    }
};
