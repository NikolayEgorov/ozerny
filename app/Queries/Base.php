<?php

namespace App\Queries;

use App\Models\Model;
use Illuminate\Database\Eloquent\Builder;

class Base extends Builder
{
    protected string $model_class = Model::class;

    public function active(): self
    {
        if(method_exists($this->model_class, 'getDeleteAtColumn')) {
            $this->whereNull($this->model_class::getDeleteAtColumn());
        }

        return $this;
    }
}
