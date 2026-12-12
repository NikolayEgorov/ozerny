<?php

namespace App\Http\Controllers\Ingeniring;

use App\Http\Controllers\Controller;
use App\Models\Generator;
use Illuminate\Http\Request;

class GeneratorController extends Controller
{
    public function generator()
    {
        return view('ingeniring.pump-house.generator', [
            'items' => Generator::query()->orderByDesc(Generator::getPrimaryKey())->paginate(25)
        ]);
    }
    public function create()
    {
        return view('ingeniring.pump-house.generator-create');
    }
    public function store(Request $request)
    {
        dd($request->all());
    }
}
