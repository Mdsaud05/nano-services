<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProviderMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in
        if (!\Illuminate\Support\Facades\Auth::check()) {
            return redirect()->route('login');
        }

        $user = \Illuminate\Support\Facades\Auth::user();

        // Check if user role is 'provider'
        if ($user->role !== 'provider') {
            return redirect('/')->with('error', 'Unauthorized access.');
        }

        // Check if provider is verified
        if (!$user->is_verified) {
            return redirect('/')->with('error', 'Your provider account is pending verification by an administrator.');
        }

        return $next($request);
    }
}
