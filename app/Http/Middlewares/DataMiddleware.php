<?php

namespace App\Http\Middlewares;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DataMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->segment(3);
        if($token !== config('app.ingeniring-data.token')) abort(404);

        return $next($request);
    }
}
