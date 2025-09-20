<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CekLogin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::get('login')) {
            return redirect()->route('login')->with('error', 'Silakan login dulu');
        }

        return $next($request);
    }
}

