<?php

namespace App\Http\Controllers;

use App\Models\House;

class HouseController extends Controller
{
    public function index()
    {
        return view('houses.index', ['items' => House::all()]);
    }
}
