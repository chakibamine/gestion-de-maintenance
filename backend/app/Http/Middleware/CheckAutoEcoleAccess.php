<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAutoEcoleAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Superuser bypasses auto-ecole access checks
        if (method_exists($user, 'isSuperuser') && $user->isSuperuser()) {
            return $next($request);
        }

        // Check if user has access to any auto ecole
        if ($user->autoEcoles()->count() === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. You do not have access to any AutoEcole.'
            ], 403);
        }

        // Get autoecole_id from the request or explicit route params ONLY.
        // Do NOT fall back to generic route('id') because many routes use {id}
        // for non-autoecole resources (e.g., dossiers), which caused false 403s.
        $autoecoleId = $request->input('autoecole_id')
            ?? $request->input('auto_ecole_id')
            ?? $request->route('autoecoleId')
            ?? $request->route('autoEcoleId');

        // If autoecole_id is provided, check membership and enforce edit permissions for mutating requests
        if ($autoecoleId) {
            $membership = $user->autoEcoles()->where('auto_ecole_id', $autoecoleId)->first();
            if (!$membership) {
                return response()->json([
                    'success' => false,
                    'message' => 'Access denied. You do not have permission to access this AutoEcole.'
                ], 403);
            }

            // For create/update operations on collections scoped by autoecole_id, require can_edit
            if ($request->isMethod('post') || $request->isMethod('put') || $request->isMethod('patch') || $request->isMethod('delete')) {
                $canEdit = (bool) ($membership->pivot->can_edit ?? false);
                if ($request->isMethod('delete')) {
                    $canEdit = (bool) ($membership->pivot->can_delete ?? false);
                }
                if (!$canEdit) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Permission denied for this operation in the selected AutoEcole.'
                    ], 403);
                }
            }
        }

        return $next($request);
    }
} 