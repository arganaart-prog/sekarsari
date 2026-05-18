<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAllowedOrigin
{
    public function handle(Request $request, Closure $next): Response
    {
        $origin = $request->headers->get('Origin');

        if ($origin && !$this->isAllowed($origin)) {
            abort(403, 'Origin not allowed.');
        }

        return $next($request);
    }

    /**
     * @return array<int, string>
     */
    private function allowedOrigins(): array
    {
        return array_values(array_filter(
            config('cors.allowed_origins', []),
            fn (string $origin): bool => $origin !== '*'
        ));
    }

    private function isAllowed(string $origin): bool
    {
        if (in_array($origin, $this->allowedOrigins(), true)) {
            return true;
        }

        foreach (config('cors.allowed_origins_patterns', []) as $pattern) {
            if (@preg_match($pattern, $origin) === 1) {
                return true;
            }
        }

        return false;
    }
}
