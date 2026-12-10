<?php

use App\Services\AppAuth;

if(! function_exists('appAuth')) {
    function appAuth(): AppAuth
    {
        return AppAuth::getInstance();
    }
}
