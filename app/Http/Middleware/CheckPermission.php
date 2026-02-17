<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission)
    {
        $user = $request->user();
        $allowed = DB::table('role_permission')
            ->join('permissions', 'permissions.id', '=', 'role_permission.permission_id')
            ->where('role_permission.role_id', $user->role_id)
            ->where('permissions.name', $permission)
            ->exists();

        abort_unless($allowed, 403, 'Unauthorized');

        return $next($request);
    }
}
