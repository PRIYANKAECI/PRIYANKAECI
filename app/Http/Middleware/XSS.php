<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Request;
use Symfony\Component\HttpFoundation\Response;

class XSS
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function handle($request, Closure $next){
        if (!in_array(strtolower($request->method()), ['get', 'put', 'post'])) {
            return $next($request);
        }
        $uri = Request::getRequestUri();
        if ( 
            strpos(Request::getRequestUri(), 'script') || strpos(Request::getRequestUri(), '<script>') || 
            strpos(Request::getRequestUri(), '<') || strpos(Request::getRequestUri(), '>') ||
            strpos(Request::path(), 'script') || strpos(Request::path(), '<script>') || 
            strpos(Request::path(), '<') || strpos(Request::path(), '>') || 
            strpos(Request::path(), '#') || strpos(Request::path(), '%') || strpos(Request::path(), '{') || strpos(Request::path(), '}') ||
            strpos(Request::path(), '|') || strpos(Request::path(), '^') || strpos(Request::path(), '~') || strpos(Request::path(), '[') || 
            strpos(Request::path(), ']') || strpos(Request::path(), '`') || strpos(Request::path(), '@') || strpos(Request::path(), '&amp;')
        ){
            $uri = strip_tags($uri);
            error_log("XSS Malicious Activity Found!! " . $uri);
            abort(400, 'Bad Request!!');
        }
        return $next($request);
    }

}
