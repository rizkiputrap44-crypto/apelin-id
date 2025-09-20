<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthSession
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('login')) {
            return redirect()->route('login.form')->with('error', 'Silahkan login terlebih dahulu!');
        }
        return $next($request);
    }
}
