<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CandidateMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('candidate-login')
                ->with('error', 'Please login to access this page.');
        }

        if (Auth::user()->role !== 'candidate'){
            abort(403,'Unauthorized access. Candidate role required.');
        }

        return $next($request);
    }
}
