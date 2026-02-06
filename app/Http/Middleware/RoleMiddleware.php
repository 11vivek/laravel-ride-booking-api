<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        // 🔓 DEV MODE → sab allow
        if (env('DEV_MODE') === true || env('DEV_MODE') === 'true') {
            return $next($request);
        }

        // session me role exist karta hai ya nahi
        if (!session()->has('role')) {
            abort(403, 'Unauthorized access');
        }
        
        if (session('role') !== $role) {
            abort(403, 'Unauthorized Access');
        }

        return $next($request);
    }
}
