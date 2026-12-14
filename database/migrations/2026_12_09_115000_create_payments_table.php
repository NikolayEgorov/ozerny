<?php

use App\Models\User;
use App\Models\House;
use App\Models\Fundraising;
use App\Services\Migration;
use App\Models\Payment as Model;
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
        $table->unsignedSmallInteger($this->getModel()::getSumColumn());
        $table->unsignedBigInteger($this->getModel()::getHouseIdColumn());
        $table->unsignedBigInteger($this->getModel()::getFundraisingIdColumn());
        $table->dateTime($this->getModel()::getDateColumn());
        $table->unsignedBigInteger($this->getModel()::getManagerIdColumn());
        $table->dateTime($this->getModel()::getDeletedAtColumn())->nullable();
        $table->dateTime($this->getModel()::getDeleteManagerIdColumn())->nullable();

        $table->foreign($this->getModel()::getFundraisingIdColumn())->references(Fundraising::getPrimaryKey())->on(Fundraising::getTableName());
        $table->foreign($this->getModel()::getHouseIdColumn())->references(House::getPrimaryKey())->on(House::getTableName());
        $table->foreign($this->getModel()::getDeleteManagerIdColumn())->references('id')->on(User::getTableName());
        $table->foreign($this->getModel()::getManagerIdColumn())->references('id')->on(User::getTableName());
    }
};
