<?php

namespace App\Http\Controllers;

class IndexController extends Controller
{
    public function index()
    {
        return view('welcome');
    }
    public function information()
    {
        return view('information');
    }
}
