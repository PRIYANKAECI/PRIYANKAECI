<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class SessionHandling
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
        if($user = Auth::check())
        {
            return redirect('/')->with('alreadyLoggedIn', 'You are already logged in!');

        }
        return $next($request);
    }
}
