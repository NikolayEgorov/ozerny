<?php

namespace App\Http\Controllers;

use App\Models\Fundraising;

class FundraisingController extends Controller
{
    public function index()
    {
        return view('fundraising.index', ['items' => Fundraising::all()]);
    }
    public function create()
    {
        return view('fundraising.create');
    }
}
