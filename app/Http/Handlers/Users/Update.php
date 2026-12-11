<?php

namespace App\Http\Handlers\Users;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Update extends Store
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->user = User::getById($request->post('user_id'));
    }

    protected function passwordUpdate(): self
    {
        $password = $this->getRequest()->post(User::getPasswordColumn());
        $repeat = $this->getRequest()->post('password_repeat');

        if($password && $repeat && ($password === $repeat)) {
            $this->user->password = Hash::make($password);
        }

        return $this;
    }
}
