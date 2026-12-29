<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class Cors
{
    public function handle($request, Closure $next)
    {
        //return $next($request);
        $response = $next($request);

        $response->headers->remove('X-Powered-By');
        @header_remove('X-Powered-By');

        //$response->headers->set('Access-Control-Allow-Origin' , null);
        $response->headers->set('Access-Control-Allow-Methods', 'POST, GET');
        //$response->headers->set('Clear-Site-Data', "\"cache\", \"storage\"");
        $response->headers->set('Clear-Site-Data', "'cache', 'storage', 'cookies'");
        //$response->headers->set('Clear-Site-Data', "\"cache\", \"cookies\", \"storage\"");
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Accept, Authorization, X-Requested-With, Application');

        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Permissions-Policy (narrow policy - deny sensitive features by default)
        // adjust features as needed for your app
        $response->headers->set('Permissions-Policy', "geolocation=(), microphone=(), camera=(), fullscreen=(self)");
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('x-content-type-options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }
}
