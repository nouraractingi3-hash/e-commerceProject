<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::user()->is_admin) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
        return $next($request);
    }

    // public function handle(Request $request, Closure $next): Response
    // {
    //     $user = $request->user() ?? Auth::user();

    //     if (! ($user?->is_admin ?? false)) {
    //         return response()->json(['message' => 'Forbidden.'], 403);
    //     }

    //     return $next($request);
    // }
}
