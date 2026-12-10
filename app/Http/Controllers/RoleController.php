<?php

namespace App\Http\Controllers;

use App\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        if(! appAuth()->user()->can()) {
            abort(403, __('Недостатньо прав'));
        }

        return view('roles.index', [
            'items' => Role::all()
        ]);
    }
    public function create()
    {
        if(! appAuth()->user()->can()) {
            abort(403, __('Недостатньо прав'));
        }
    }
}
