<?php

namespace App\Exceptions\Auth;

class UserNotFound extends \Exception
{
    public function __construct(string $login, int $code = 403, ?\Throwable $previous = null)
    {
        $message = __('Відсутній користувач з логіном ' . $login);
        parent::__construct($message, $code, $previous);
    }

    public function context(): array
    {
        abort($this->code, $this->message);
    }
}
