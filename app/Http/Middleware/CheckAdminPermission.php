<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdminPermission
{
    /**
     * Usage on a route/group: ->middleware('admin.permission:users')
     * Not wired to any route yet — attach where you want enforcement, e.g.:
     *
     *   Route::prefix('admin')->middleware(['admin','admin.permission:users'])->group(...)
     */
    public function handle(Request $request, Closure $next, string $module)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin || !$admin->hasAccess($module)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'You do not have access to this module.',
                ], 403);
            }
            abort(403, 'You do not have access to this module.');
        }

        return $next($request);
    }
}
