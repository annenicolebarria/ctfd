<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            Alert::warning('Error', 'You need to log in first.');
            return redirect()->route('login');
        }

        if (!Auth::user()->hasRole('admin')) {
            Alert::warning('Sorry', 'You are not authorized to access this page.');
            return redirect('/');
        }

        return $next($request);
    }
} 