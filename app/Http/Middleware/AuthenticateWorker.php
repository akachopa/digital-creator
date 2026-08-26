<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWorker
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        if (! hash_equals((string) config('factory.worker_token'), (string) $token)) {
            abort(401, 'Invalid worker token');
        }

        return $next($request);
    }
}
