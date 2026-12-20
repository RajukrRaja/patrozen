<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Conservative shared-cache headers for public, guest-only GET pages.
 *
 * Never applies to authenticated users, non-GET requests, error responses,
 * or URLs with a query string (search/pagination stay uncached). Browsers
 * revalidate (max-age=0); a CDN/reverse proxy may serve a shared copy for
 * five minutes. Full-page caching still needs the proxy to bypass cookies.
 */
class PublicCacheHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && $request->user() === null
            && $request->query() === []
            && $response->getStatusCode() === 200
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
        ) {
            $response->headers->set('Cache-Control', 'public, max-age=0, s-maxage=300, stale-while-revalidate=600');
            $response->headers->set('Vary', 'Cookie', false);
        }

        return $response;
    }
}
