<?php

namespace App\Http\Handlers\Users;

use App\Models\User;
use App\Http\Handlers\Base;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Update extends Base
{
    private User $user;

    public function __construct(Request $request)
    {
        $this->user = User::getById($request->post('user_id'));
        parent::__construct($request);
    }

    private function passwordUpdate(): self
    {
        $password = $this->getRequest()->post(User::getPasswordColumn());
        $repeat = $this->getRequest()->post('password_repeat');

        if($password && $repeat && ($password === $repeat)) {
            $this->user->password = Hash::make($password);
        }

        return $this;
    }
    protected function process(): void
    {
        $this->user->phone = $this->getRequest()->post(User::getPhoneColumn());
        $this->passwordUpdate()->getResponse()->setStatus($this->user->save());
    }
}
