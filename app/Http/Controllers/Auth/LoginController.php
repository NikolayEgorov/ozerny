<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Exceptions\Auth\UserNotFound;
use App\Exceptions\Auth\UserNotVerified;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    protected string $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function username(): string
    {
        return User::getUsernameColumn();
    }
    protected function attemptLogin(Request $request)
    {
        $login = $this->username();

        $user = User::query()->where($login, $request->post($this->username()))->first();
        if(! $user) throw new UserNotFound($login);

        if(! $user->isActive()) throw new UserNotVerified;

        return $this->guard()->attempt(
            $this->credentials($request), $request->boolean('remember')
        );
    }
}
