<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Attach defensive HTTP security headers without breaking existing assets,
     * inline scripts, CDN fonts/icons, Leaflet maps, or local HTTP development.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $headers = $response->headers;

        if (! $headers->has('X-Content-Type-Options')) {
            $headers->set('X-Content-Type-Options', 'nosniff');
        }

        if (! $headers->has('X-Frame-Options')) {
            $headers->set('X-Frame-Options', 'SAMEORIGIN');
        }

        if (! $headers->has('Referrer-Policy')) {
            $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        }

        if (! $headers->has('Permissions-Policy')) {
            $headers->set('Permissions-Policy', 'camera=(self), geolocation=(self), microphone=(), payment=()');
        }

        if (! $headers->has('Cross-Origin-Opener-Policy')) {
            $headers->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        }

        if ($request->isSecure() && ! $headers->has('Strict-Transport-Security')) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $contentType = strtolower((string) $headers->get('Content-Type', ''));
        if (($contentType === '' || str_contains($contentType, 'text/html')) && ! $headers->has('Content-Security-Policy')) {
            $upgradeDirective = $request->isSecure() ? ' upgrade-insecure-requests;' : '';
            $csp = implode(' ', [
                "default-src 'self' https: data: blob:;",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https:;",
                "style-src 'self' 'unsafe-inline' https:;",
                "img-src 'self' https: http: data: blob:;",
                "font-src 'self' https: data:;",
                "media-src 'self' https: blob: data:;",
                "connect-src 'self' https: http: ws: wss:;",
                "frame-src 'self' https:;",
                "object-src 'none';",
                "base-uri 'self';",
                "frame-ancestors 'self';",
                "form-action 'self' https:;",
            ]).$upgradeDirective;

            $headers->set('Content-Security-Policy', $csp);
        }

        return $response;
    }
}
