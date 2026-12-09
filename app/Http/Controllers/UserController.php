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
        return view('users.profile', ['item' => User::getById($id)]);
    }
}
