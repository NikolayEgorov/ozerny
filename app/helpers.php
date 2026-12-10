<?php

use App\Services\AppAuth;
use Carbon\CarbonInterface;

if(! function_exists('appAuth')) {
    function appAuth(): AppAuth
    {
        return AppAuth::getInstance();
    }
}
if(! function_exists('lNow')) {
    function lNow(): CarbonInterface
    {
        return now()->addHours(2);
    }
}
