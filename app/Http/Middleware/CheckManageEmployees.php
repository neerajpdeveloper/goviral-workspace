<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckManageEmployees
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        $isAdmin = $user && (
            (isset($user->role) && $user->role == 'admin') ||
            (method_exists($user, 'roles') && $user->roles->pluck('name')->contains(function($name) {
                return strtolower($name) === 'admin';
            }))
        );

        $hasAccess = $isAdmin || (method_exists($user, 'hasPermissionTo') && $user->hasPermissionTo('manage-employees'));

        if (!$hasAccess) {
            abort(403, 'Unauthorized action. You do not have permission to manage employees.');
        }

        return $next($request);
    }
}