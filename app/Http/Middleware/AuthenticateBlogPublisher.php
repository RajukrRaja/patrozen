<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateBlogPublisher
{
    public function handle(Request $request, Closure $next): Response
    {
        $digest = config('patrozen-blog-publisher.token_sha256');
        $token = $request->bearerToken();
        if (!config('patrozen-blog-publisher.enabled') ||
            !is_string($digest) || !preg_match('/^[a-f0-9]{64}$/D', $digest) ||
            !is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token) ||
            !hash_equals($digest, hash('sha256', $token))) {
            return response()->json(['message' => 'Unauthorized.'], 401)
                ->header('Cache-Control', 'no-store');
        }

        // All bridge responses are JSON; no session/cookie-based authorization.
        $request->headers->set('Accept', 'application/json');

        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');
        return $response;
    }
}
