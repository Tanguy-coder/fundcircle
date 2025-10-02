<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permissionCode): Response
    {
        if (!Auth::check()) {
            // Not authenticated, redirect to login
            return redirect('login');
        }

        $user = Auth::user();

        if (!$user->hasPermissionTo($permissionCode)) {
            // User does not have the required permission
            abort(403, 'ACTION NON AUTORISÉE.');
        }

        return $next($request);
    }
}