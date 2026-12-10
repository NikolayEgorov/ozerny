<?php

use App\Services\Migration;
use App\Models\Claim as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function getTable(): string
    {
        return 'permissions_roles';
    }

    protected function migrationUp(Blueprint $table): void
    {
        $table->unsignedBigInteger('permission_id');
        $table->unsignedBigInteger('role_id');

        $table->unique(['permission_id', 'role_id']);
    }
};
