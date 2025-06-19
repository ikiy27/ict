<?php
namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

if (!function_exists('hasPermissionAccess')) {
    /**
     * Check if current user's role has access to a specific module and action
     *
     * @param string $moduleName
     * @param int $actionId
     * @return bool
     */
    function hasPermissionAccess($moduleName, $actionId)
    {
        $user = Auth::user();
        if (!$user) return false;

        $permission = DB::table('permissions')
            ->where('name', $moduleName)
            ->first();

        if (!$permission) return false;

        return DB::table('peranan_akses')
            ->where('role_id', $user->role_id)
            ->where('permission_id', $permission->id)
            ->where('action_id', $actionId)
            ->exists();
    }
}
