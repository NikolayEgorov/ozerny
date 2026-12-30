<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Handlers\Users\Update;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['items' => User::active()]);
    }
    public function profile(int $id)
    {
        if($id !== appAuth()->user()->id) {
            if(! appAuth()->user()->can()) {
                abort(403, __('Ви маєте доступ для редагування лише свого профілю'));
            }
        }

        return view('users.profile', ['item' => User::getById($id)]);
    }
    public function create(Request $request)
    {
        if(! appAuth()->user()->can()) {
            abort(403, __('Ви маєте доступ для редагування лише свого профілю'));
        }

        return view('users.create', ['item' => new User]);
    }
    public function store(Request $request)
    {
        return redirect()->route('users.profile', ['id' => appAuth()->user()->id]);
    }
    public function update(Request $request)
    {
        $this->setResponse((new Update($request))->getResponse());
        return redirect()->route('users.profile', ['id' => appAuth()->user()->id]);
    }
}
