<?php

namespace App\Exceptions\Auth;

class UserNotFound extends \Exception
{
    public function __construct(string $message = "", int $code = 403, ?\Throwable $previous = null)
    {
        $message = __('Відсутній користувач з таким логіном');
        parent::__construct($message, $code, $previous);
    }

    public function context(): array
    {
        abort($this->code, $this->message);
    }
}
