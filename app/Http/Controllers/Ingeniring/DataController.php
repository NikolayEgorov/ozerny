<?php

namespace App\Http\Controllers\Ingeniring;

use App\Http\Controllers\Controller;
use App\Http\Middlewares\DataMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataController extends Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->middleware(DataMiddleware::class);
    }

    public function data(Request $request)
    {
        $this->getResponse()->setStatus(DB::table('data')->insert([
            'params' => json_encode($request->all()), 'hour' => now()->hour, 'time' => now()->toDateTimeString()
        ]));

        return $this->response();
    }
}
