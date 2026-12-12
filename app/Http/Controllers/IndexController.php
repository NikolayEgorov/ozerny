<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        return view('welcome');
    }
    public function test(Request $request)
    {
        return $request->input('param1') . ' + ' . $request->input('param2');
    }
    public function information()
    {
        return view('information');
    }
}
