<?php

namespace App\Http\Handlers\Payments;

use App\Models\Balance;
use App\Models\Payment;
use App\Http\Handlers\Base;
use App\Models\Fundraising;

class Delete extends Base
{
    protected function process(): void
    {
        $item = Payment::getById($this->getRequest()->post('payment_id'));
        $this->getResponse()->setStatus($item->selfRemove());
    }
}
