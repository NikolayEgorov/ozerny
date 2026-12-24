<?php

namespace App\Http\Handlers\Claims;

use App\Models\Claim;
use App\Http\Handlers\Base;
use App\Models\Fundraising;

class Store extends Base
{
    protected function process(): void
    {
        $title = $this->getRequest()->input(Claim::getTitleColumn());
        $sum = intval($this->getRequest()->input(Claim::getSumColumn()));
        $description = $this->getRequest()->input(Claim::getDescriptionColumn());
        $fundraising_id = intval($this->getRequest()->input(Claim::getFundraisingIdColumn()));

        if(! $sum || ! $fundraising_id) dd(__('Сума або збір незаповнені'));

        $fundraising = Fundraising::getById($fundraising_id);
        if(! $title) $title = $fundraising->title;

        $this->getResponse()->setStatus(Claim::pay($sum, $title, $fundraising_id, $description));
    }
}
