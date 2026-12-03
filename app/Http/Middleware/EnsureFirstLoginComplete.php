<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureFirstLoginComplete
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->is_first_login) {
            $target = $user->avatar_id
                ? route('first-login.password')
                : route('first-login.avatar');

            return redirect($target);
        }

        return $next($request);
    }
}
