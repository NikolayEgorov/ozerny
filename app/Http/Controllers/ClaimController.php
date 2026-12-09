<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Model;
use App\Models\Fundraising;
use Illuminate\Http\Request;
use App\Http\Handlers\Claims\Store;

class ClaimController extends Controller
{
    public function index()
    {
        return view('claims.index', ['items' => Claim::query()->orderByDesc(Model::getPrimaryKey())->paginate(25)]);
    }
    public function create()
    {
        return view('claims.create', [
            'fundraisings' => Fundraising::active()
        ]);
    }
    public function store(Request $request)
    {
        (new Store($request))->getResponse();
        return response()->redirectToRoute('payments.index');
    }
}
