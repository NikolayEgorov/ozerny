<?php

namespace App\Http\Controllers;

use App\Models\Generator;

class GeneratorController extends Controller
{
    public function index()
    {
        return view('ingeniring.pump-house.generator', [
            'items' => Generator::query()->orderByDesc(Generator::getPrimaryKey())->paginate(25)
        ]);
    }
    public function create()
    {
        return view('ingeniring.pump-house.generator-create');
    }
}
