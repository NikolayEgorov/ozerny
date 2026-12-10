<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['items' => User::active()]);
    }
    public function profile(int $id)
    {
        if($id !== auth()->user()->id) abort(403, __('Ви маєте доступ для редагування лише свого профілю'));
        return view('users.profile', ['item' => User::getById($id)]);
    }
}
