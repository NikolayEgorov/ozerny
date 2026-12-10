<?php

namespace App\Services;

use App\Models\User;

class AppAuth
{
    private static self|null $instance = null;

    private function __construct() {}
    public function user(): User|null
    {
        return auth()->user();
    }
    public static function getInstance(): self
    {
        if(! self::$instance) self::$instance = new self;
        return self::$instance;
    }
}
