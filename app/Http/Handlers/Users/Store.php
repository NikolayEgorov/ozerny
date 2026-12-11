<?php

namespace App\Http\Handlers\Users;

use App\Models\User;
use App\Http\Handlers\Base;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Store extends Base
{
    protected User $user;

    public function __construct(Request $request)
    {
        $this->user = new User();
        parent::__construct($request);
    }

    protected function passwordUpdate(): self
    {
        $password = $this->getRequest()->post(User::getPasswordColumn());
        $repeat = $this->getRequest()->post('password_repeat');

        if($password && $repeat && ($password === $repeat)) {
            $this->user->password = Hash::make($password);
        } else throw new \Exception(__('Паролі не співпадають, або не заповнені'));

        return $this;
    }
    protected function process(): void
    {
        $this->user->name = $this->getRequest()->post(User::getNameColumn());
        $this->user->surname = $this->getRequest()->post(User::getSurnameColumn());
        $this->user->middle_name = $this->getRequest()->post(User::getMiddleNameColumn());

        $this->user->phone = $this->getRequest()->post(User::getPhoneColumn());
        $this->passwordUpdate()->getResponse()->setStatus($this->user->save());
    }
}
