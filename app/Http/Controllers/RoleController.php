<?php

namespace App\Http\Controllers;

class RoleController extends Controller
{
    public function index()
    {
        abort(403, __('Недостатньо прав'));
    }
    public function add()
    {
        abort(403, __('Недостатньо прав'));
    }
}
