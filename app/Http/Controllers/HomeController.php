<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $start = now();
        $start->startOfMonth();

        $end = now();
        $end->endOfMonth();

        return view('home', [
            'fundraisings_sum' => Payment::fullSum($start, $end),
        ]);
    }
}
