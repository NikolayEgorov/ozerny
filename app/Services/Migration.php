<?php

namespace App\Services;

use App\Models\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\ColumnDefinition;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Migrations\Migration as BaseMigration;

abstract class Migration extends BaseMigration
{
    protected string $model_class;
    private Model $model;
    private Builder $schema;
    protected bool $with_id = true;
    protected bool $timestamps = true;

    protected const string CURR_TMS          = 'CURRENT_TIMESTAMP';
    protected const string CURR_TMS_ON_UPD   = self::CURR_TMS . ' on update CURRENT_TIMESTAMP';

    public function __construct()
    {
        $model_class = $this->getModelClassName();
        $this->model = new $model_class();

        $this->schema = Schema::connection($this->getModel()->getConnectionName());
    }

    protected function getSchema(): Builder
    {
        return $this->schema;
    }
    protected function getModelClassName(): string
    {
        return $this->model_class;
    }

    /** @return EloquentModel|Model */
    protected function getModel()
    {
        return $this->model;
    }

    protected function getTable(): string
    {
        return $this->getModel()->getTable();
    }

    protected function id(Blueprint $table): ColumnDefinition
    {
        if(method_exists($this->getModel(), 'getPrimaryKey')){
            return $table->id($this->getModel()->getPrimaryKey());
        }

        return $table->id();
    }

    protected function timestamp(Blueprint $table, string $column, bool $curr_tmst_on_update = false,  bool $curr_tmst_on_create = true, $precision = 0): ColumnDefinition
    {
        $Column = $table->timestamp($column, $precision);

        if($curr_tmst_on_update) $Column->default(DB::raw(self::CURR_TMS_ON_UPD));
        elseif($curr_tmst_on_create) $Column->default(DB::raw(self::CURR_TMS));

        return $Column;
    }
    protected function timestamps(Blueprint $table): void
    {
        $this->timestamp($table, $this->getModel()->getCreatedAtColumn());
        $this->timestamp($table, $this->getModel()->getUpdatedAtColumn(), true);
    }

    abstract protected function migrationUp(Blueprint $table): void;

    public function up(): void
    {
        if(! $this->getSchema()->hasTable($this->getTable())) {
            $this->getSchema()->create($this->getTable(), function (Blueprint $table) {
                if ($this->with_id) $this->id($table);
                $this->migrationUp($table);
                if ($this->timestamps) $this->timestamps($table);
            });
        }
    }

    public function down(): void
    {
        $this->getSchema()->dropIfExists($this->getTable());
    }
}
