<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\Model;
use App\Models\Payment;
use App\Models\Fundraising;
use Illuminate\Http\Request;
use App\Http\Handlers\Payments\Store;

class PaymentController extends Controller
{
    public function index()
    {
        return view('payments.index', ['items' => Payment::query()->orderByDesc(Model::getPrimaryKey())->paginate(25)]);
    }
    public function create()
    {
        return view('payments.create', [
            'fundraisings' => Fundraising::active(),
            'houses' => House::query()->get()
        ]);
    }
    public function store(Request $request)
    {
        (new Store($request))->getResponse();
        return response()->redirectToRoute('payments.index');
    }
}
