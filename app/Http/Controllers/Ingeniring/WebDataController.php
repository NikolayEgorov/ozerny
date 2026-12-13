<?php

namespace App\Http\Controllers\Ingeniring;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class WebDataController extends Controller
{
    public function index()
    {
        return view('ingeniring.data.index');
    }
    public function getData(): JsonResponse
    {
        $params = DB::table('data')->where('hour', now()->hour)->get();

        $temperatures = []; $humidity = [];
        foreach ($params as $param) {
            $_params = json_decode($param->params);
            $temperatures[] = floatval($_params->param1);
            $humidity[] = floatval($_params->param2);
        }

        if(count($temperatures)) {
            $temperature = round(array_sum($temperatures) / count($temperatures), 2);
            $this->getResponse()->addData('temperature', $temperature)->setOk();
        }

        if(count($humidity)) {
            $humidity = round(array_sum($humidity) / count($humidity), 2);
            $this->getResponse()->addData('humidity', $humidity)->setOk();
        }

        return $this->response();
    }
}
