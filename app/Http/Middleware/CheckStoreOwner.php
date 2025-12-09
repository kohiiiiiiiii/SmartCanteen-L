<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStoreOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if ($user && method_exists($user, 'isStoreOwner') && $user->isStoreOwner()) {
            return $next($request);
        }

        return redirect('/login')->with('error', 'Store owner access required.');
    }
}
