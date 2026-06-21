<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Verify user is logged in
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // 2. Verify user has the expected role
        if ($request->user()->role !== $role) {
            if ($role === 'admin') {
                // Cashier trying to access admin route: abort with 403
                abort(403, 'Unauthorized action. Kasir tidak diperbolehkan mengakses halaman Admin.');
            } else {
                // Admin trying to access cashier route: redirect to admin dashboard
                return redirect()->route('admin.dashboard');
            }
        }

        return $next($request);
    }
}
