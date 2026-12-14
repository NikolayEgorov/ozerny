<?php

use App\Models\Fundraising;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    if(! Fundraising::monthlyExists()) {
        Fundraising::createMonthly();
    }
})->twiceDaily(0, 1);
