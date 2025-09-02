<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission = null): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - JWT token required'
            ], 401);
        }

        // Superuser bypasses all maintenance access checks
        if (method_exists($user, 'isSuperuser') && $user->isSuperuser()) {
            return $next($request);
        }

        // For now, allow all authenticated users to access maintenance
        // TODO: Implement proper permission checking later
        
        // Basic permission check for admin-only endpoints
        if ($permission === 'admin' && !$user->isSuperuser()) {
            return response()->json([
                'success' => false,
                'message' => 'Admin permission required for this endpoint.'
            ], 403);
        }

        return $next($request);
    }
}
