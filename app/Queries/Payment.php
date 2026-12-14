<?php

namespace App\Queries;

use App\Models\Payment as Model;

class Payment extends Base
{
    protected string $model_class = Model::class;
    public function find($id, $columns = ['*']): Model|null
    {
        /** @var Model */
        return parent::find($id, $columns);
    }
}
