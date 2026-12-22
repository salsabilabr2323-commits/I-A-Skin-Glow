<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()
                ->guest(route('customer.login'));
        }

        if (Auth::user()->is_admin) {
            return redirect()->route('home')
                ->with('error', 'Admin tidak dapat melakukan checkout sebagai customer.');
        }

        return $next($request);
    }
}
