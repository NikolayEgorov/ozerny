<?php

namespace App\Http\Controllers;

use App\Models\Generator;

class GeneratorController extends Controller
{
    public function index()
    {
        return view('ingeniring.pump-house.generator', [
            'items' => Generator::all()
        ]);
    }
}
