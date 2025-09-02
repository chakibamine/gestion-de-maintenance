<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckResourceAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $resourceModel): Response
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Superuser bypasses resource access checks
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

        // Get the resource ID from the route
        $resourceId = $request->route('dossierId') ?? $request->route('studentId') ?? $request->route('id');
        
        if ($resourceId) {
            // Get the resource and check if user has access to its auto-ecole
            $resource = app("App\\Models\\{$resourceModel}")->find($resourceId);
            
            if (!$resource) {
                return response()->json([
                    'success' => false,
                    'message' => 'Resource not found'
                ], 404);
            }

            // Check if the resource has an auto-ecole relationship
            $autoecoleId = null;
            
            if (isset($resource->autoecole_id)) {
                $autoecoleId = $resource->autoecole_id;
            } elseif (isset($resource->auto_ecole_id)) {
                $autoecoleId = $resource->auto_ecole_id;
            } elseif (method_exists($resource, 'student')) {
                // For resources that relate to students (like dossiers)
                $resource->loadMissing('student');
                if ($resource->student) {
                    $autoecoleId = $resource->student->auto_ecole_id ?? $resource->student->autoecole_id;
                }
            }

            if ($autoecoleId) {
                $membership = $user->autoEcoles()->where('auto_ecole_id', $autoecoleId)->first();
                if (!$membership) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Access denied. You do not have permission to access this resource.'
                    ], 403);
                }

                // Enforce edit/delete permissions based on HTTP method
                if ($request->isMethod('delete')) {
                    $canDelete = (bool) ($membership->pivot->can_delete ?? false);
                    if (!$canDelete) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Permission denied. You are not allowed to delete this resource.'
                        ], 403);
                    }
                } elseif ($request->isMethod('put') || $request->isMethod('patch') || $request->isMethod('post')) {
                    $canEdit = (bool) ($membership->pivot->can_edit ?? false);
                    if (!$canEdit) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Permission denied. You are not allowed to modify this resource.'
                        ], 403);
                    }
                }
            }
        }

        return $next($request);
    }
}
