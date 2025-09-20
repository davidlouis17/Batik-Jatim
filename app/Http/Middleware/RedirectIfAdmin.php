<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAdmin
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'admin' && $request->path() === 'dashboard') {
            return redirect('/admin/dashboard');
        }
        return $next($request);
    }
}
