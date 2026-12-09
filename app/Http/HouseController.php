<?php

namespace App\Http;

use App\Models\House;
use App\Http\Controllers\Controller;

class HouseController extends Controller
{
    public function index()
    {
        return view('houses.index', ['items' => House::all()]);
    }
}
