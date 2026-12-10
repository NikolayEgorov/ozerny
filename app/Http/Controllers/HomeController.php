<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Payment;
use App\Models\Balance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
            'claims_sum' => Claim::fullSum($start, $end),
            'balance' => Balance::current()
        ]);
    }
}
