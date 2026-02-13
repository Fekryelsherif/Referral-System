<?php

namespace App\Http\Middleware;

use Closure;

class IsAdmin
{
    public function handle($request, Closure $next)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'غير مصرح لك بالدخول');
        }

        return $next($request);
    }
}
