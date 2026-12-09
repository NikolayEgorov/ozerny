<?php

namespace App\Exceptions\Auth;

class UserNotVerified extends \Exception
{
    public function __construct(string $message = "", int $code = 403, ?\Throwable $previous = null)
    {
        $message = __('Профіль невирифіковано, зверніться до адміністратора');
        parent::__construct($message, $code, $previous);
    }

    public function context(): array
    {
        abort($this->code, $this->message);
    }
}
