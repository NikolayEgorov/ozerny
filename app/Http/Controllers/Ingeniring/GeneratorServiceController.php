<?php

namespace App\Http\Controllers\Ingeniring;

use App\Http\Controllers\Controller;

class GeneratorServiceController extends Controller
{
    public function index()
    {
        return view('ingeniring.pump-house.generator-service.index', [
            'items' => []
        ]);
    }
    public function create()
    {
        return view('ingeniring.pump-house.generator-service.create', []);
    }
}
