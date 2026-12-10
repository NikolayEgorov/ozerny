<?php

use App\Services\Migration;
use App\Models\Permission as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function getTable(): string
    {
        return 'permissions';
    }

    protected function migrationUp(Blueprint $table): void
    {
        $table->string('title', 50);
        $table->string('description');

        $table->unique('title');
    }
};
