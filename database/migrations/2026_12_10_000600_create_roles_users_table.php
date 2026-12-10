<?php

use App\Services\Migration;
use App\Models\Role as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function getTable(): string
    {
        return 'role_user';
    }

    protected function migrationUp(Blueprint $table): void
    {
        $table->unsignedBigInteger('user_id');
        $table->unsignedBigInteger('role_id');

        $table->unique(['user_id', 'role_id']);
    }
};
