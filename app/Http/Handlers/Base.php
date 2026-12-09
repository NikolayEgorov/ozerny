<?php

namespace App\Http\Handlers;

use App\Services\Response;
use Illuminate\Http\Request;

abstract class Base
{
    private Request $request;
    private Response $response;

    public function __construct(Request $request)
    {
        $this->response = Response::create()->setFail();
        $this->request = $request;

        $this->process();
    }

    abstract protected function process(): void;
    public function getResponse(): Response
    {
        return $this->response;
    }
    public function getRequest(): Request
    {
        return $this->request;
    }
}
