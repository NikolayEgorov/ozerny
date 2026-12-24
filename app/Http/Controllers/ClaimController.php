<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Model;
use App\Models\Fundraising;
use Illuminate\Http\Request;
use App\Enums\PermissionsEnum;
use App\Http\Handlers\Claims\Store;

class ClaimController extends Controller
{
    public function index()
    {
        return view('claims.index', ['items' => Claim::query()->orderByDesc(Model::getPrimaryKey())->paginate(25)]);
    }
    public function create()
    {
        if(! appAuth()->user()->can(PermissionsEnum::FINANCES)) {
            abort(403, __('Недостатньо прав'));
        }

        return view('claims.create', [
            'fundraisings' => Fundraising::active()
        ]);
    }
    public function store(Request $request)
    {
        if(! appAuth()->user()->can(PermissionsEnum::FINANCES)) {
            abort(403, __('Недостатньо прав'));
        }

        (new Store($request))->getResponse();
        return response()->redirectToRoute('claims.index');
    }
}
