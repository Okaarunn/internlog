<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureCapability
{
    public function handle(Request $request, Closure $next, string $capability)
    {
        $admin = Auth::guard('admins')->user();

        if (! $admin || ! $admin->can_do($capability)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
