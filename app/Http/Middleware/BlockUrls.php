<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Request;

class BlockUrls
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (
            $request->has('rest_route') ||
            $request->has('controller') ||
            $request->has('s') ||
            $request->has('m') ||
            $request->has('season') ||
            $request->has('target') ||
            $request->has('lang') ||
            $request->has('p') ||
            $request->has('file') ||
            $request->has('op') ||
            $request->has('advSearch') ||
            $request->has('wmcAction') ||
            $request->has('currentpath') ||
            $request->has('user') ||
            $request->has('dlsearch') ||
            $request->has('page_id') ||
            ( $request->has('page') && !preg_match('/^\d+$/', $request->get('page')) ) || 
            (strpos(Request::path(), 'SELECT') && strpos(Request::path(), 'FROM')) ||
            strpos(Request::getRequestUri(), 'root') || strpos(Request::getRequestUri(), 'vendor') || strpos(Request::getRequestUri(), 'bin') || 
            strpos(Request::getRequestUri(), 'var-dump-server') || strpos(Request::getRequestUri(), 'nslookup') || 
            strpos(Request::getRequestUri(), 'cmd') || strpos(Request::getRequestUri(), 'fu-disallowed-mime-type') ||
            strpos(Request::getRequestUri(), 'echo') || strpos(Request::getRequestUri(), 'exec') ||
            strpos(Request::getRequestUri(), 'dcname') ||
            strpos(Request::path(), '.php') || strpos(Request::path(), '.orig') || strpos(Request::path(), '.save') || strpos(Request::path(), '.exe') ||
            strpos(Request::path(), '.sav') || strpos(Request::path(), '.origtemp') || strpos(Request::path(), '.tar') || strpos(Request::path(), '.inc') ||
            strpos(Request::path(), '.jar') || strpos(Request::path(), '.temp') || strpos(Request::path(), '<') || strpos(Request::path(), '>') || 
            strpos(Request::path(), '#') || strpos(Request::path(), '%') || strpos(Request::path(), '{') || strpos(Request::path(), '}') ||
            strpos(Request::path(), '|') || strpos(Request::path(), '^') || strpos(Request::path(), '~') || strpos(Request::path(), '[') || 
            strpos(Request::path(), ']') || strpos(Request::path(), '`') || strpos(Request::path(), '@') || strpos(Request::path(), '&amp;')
        ) {
            return abort(404);
        }

        return $next($request);
    }
}
