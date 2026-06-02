<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class XRequestIdMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $provided = trim((string) $request->header('X-Request-Id', ''));
        $requestId = $provided !== '' ? $provided : (string) Str::uuid();

        // Store request id on the request so the exception renderer can reuse it.
        $request->attributes->set('request_id', $requestId);

        // Attach trace id to all logs produced during the request.
        Context::add('trace_id', $requestId);

        $response = $next($request);

        $response->headers->set('X-Request-Id', $requestId);

        return $response;
    }
}

