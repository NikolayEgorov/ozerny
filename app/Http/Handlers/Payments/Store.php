<?php

namespace App\Http\Handlers\Payments;

use App\Models\Balance;
use App\Models\Payment;
use App\Http\Handlers\Base;
use App\Models\Fundraising;

class Store extends Base
{
    protected function process(): void
    {
        $sum = intval($this->getRequest()->post(Payment::getSumColumn()));
        $house_id = intval($this->getRequest()->post(Payment::getHouseIdColumn()));
        $f_id = intval($this->getRequest()->post(Payment::getFundraisingIdColumn()));

        $this->getResponse()->setStatus(boolval(Payment::add($sum, $f_id, $house_id)));
        if($this->getResponse()->isFail()) return;

        $this->getResponse()->setStatus(Fundraising::getById($f_id)->updateSum($sum));
        if($this->getResponse()->isFail()) return;
    }
}
