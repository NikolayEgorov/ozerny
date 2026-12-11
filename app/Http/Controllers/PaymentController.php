<?php

namespace App\Http\Controllers;

use App\Enums\PermissionsEnum;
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
        $query = Payment::query()->orderByDesc(Model::getPrimaryKey());

        if(! appAuth()->user()->can(PermissionsEnum::FINANCES)) {
            $query->where(Payment::getHouseIdColumn(), appAuth()->user()->house_id);
        }

        return view('payments.index', ['items' => $query->paginate(25)]);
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
