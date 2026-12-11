<?php

namespace App\Http\Controllers;

use App\Models\House;

class HouseController extends Controller
{
    public function index()
    {
        return view('houses.index', ['items' => House::query()->paginate(12)]);
    }
    public function hosts($id)
    {
        return view('houses.hosts', ['items' => House::getById($id)->hosts]);
    }
}
