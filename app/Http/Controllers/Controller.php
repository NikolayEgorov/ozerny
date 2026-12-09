<?php

namespace App\Http\Controllers;

use App\Services\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    private Response $response;

    public function __construct()
    {
        $this->response = Response::create()->setFail();
    }

    public function setResponse(Response $response): self
    {
        $this->response = $response;
        return $this;
    }
    public function getResponse(): Response
    {
        return $this->response;
    }
    public function response(): JsonResponse
    {
        return response()->json($this->response);
    }
}
