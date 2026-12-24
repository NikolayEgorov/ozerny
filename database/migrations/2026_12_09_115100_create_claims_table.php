<?php

use App\Services\Migration;
use App\Models\Fundraising;
use App\Models\Claim as Model;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    protected string $model_class = Model::class;

    protected function migrationUp(Blueprint $table): void
    {
        $table->unsignedTinyInteger(Model::getSumColumn());
        $table->string(Model::getTitleColumn());
        $table->text(Model::getDescriptionColumn())->nullable();
        $table->unsignedBigInteger(Model::getFundraisingIdColumn())->nullable();
        $table->date(Model::getDateColumn());

        $table->foreign(Model::getFundraisingIdColumn())->on(Fundraising::getTableName())->references(Fundraising::getPrimaryKey());
    }
};
