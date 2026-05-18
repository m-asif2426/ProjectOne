<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check karo user login hai ya nahi
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Check karo ke role 'admin' hai ya nahi
        if (Auth::user()->role !== 'admin') {
            // Agar admin nahi hai to Home par bhej do error ke sath
            return redirect()->route('welcome')->with('error', 'You do not have admin access.');
        }

        // 3. Agar Admin hai to aage jane do
        return $next($request);
    }
}