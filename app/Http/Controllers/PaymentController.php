<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\Model;
use App\Models\Payment;
use App\Models\Fundraising;
use Illuminate\Http\Request;
use App\Enums\PermissionsEnum;
use App\Http\Handlers\Payments\Store;
use App\Http\Handlers\Payments\Delete;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $filters = [];

        $query = Payment::query();
        if(! appAuth()->user()->can()) $query->active();

        $query->orderByDesc(Model::getPrimaryKey());
        if($request->all()[Payment::getFundraisingIdColumn()] ?? false) {
            $filters[Payment::getFundraisingIdColumn()] = $request->all()[Payment::getFundraisingIdColumn()];
            $query->where(Payment::getFundraisingIdColumn(), $filters[Payment::getFundraisingIdColumn()]);
        }

        return view('payments.index', [
            'items' => $query->paginate(25),
            'fundraisings' => Fundraising::active(),
            'filters' => $filters
        ]);
    }
    public function my(Request $request)
    {
        $query = Payment::query()
            ->where(Payment::getHouseIdColumn(), appAuth()->user()->house_id)
            ->orderByDesc(Model::getPrimaryKey());

        return view('payments.my', [
            'items' => $query->paginate(25)
        ]);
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
        if(appAuth()->user()->can(PermissionsEnum::FINANCES)) {
            abort(403, __('Недостатньо прав. Зверніться до адміністратора'));
        }

        (new Store($request))->getResponse();
        return response()->redirectToRoute('payments.index');
    }
    public function delete(Request $request)
    {
        if(appAuth()->user()->can(PermissionsEnum::FINANCES)) {
            abort(403, __('Недостатньо прав. Зверніться до адміністратора'));
        }

        (new Delete($request))->getResponse();
        return response()->redirectToRoute('payments.index');
    }
}
