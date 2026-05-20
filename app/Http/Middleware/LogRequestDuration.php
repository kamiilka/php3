<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequestDuration
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        $response = $next($request);

        Log::info('Request duration', [
            'method' => $request->method(),
            'url' => $request->url(),
            'duration_ms' => round((microtime(true) - $start) * 1000, 2),
            'status' => $response->getStatusCode(),
        ]);

        return $response;
    }
}
