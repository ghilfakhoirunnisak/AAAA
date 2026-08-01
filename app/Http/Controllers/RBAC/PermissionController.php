<?php

namespace App\Http\Controllers\Rbac;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function getRolePermissions($id)
    {
        $role = Role::findById($id);
        
        // Return names of permissions associated with the role
        $permissions = $role->permissions->pluck('name');
        
        return response()->json($permissions);
    }

    public function syncRolePermissions(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permissions' => 'nullable|array',
        ]);

        $role = Role::findById($request->role_id);

        if ($role->name === 'Super-Admin') {
            return redirect()->route('rbac.index')->with('error', 'Hak akses Super-Admin tidak dapat diubah!');
        }

        // Sync permissions
        $permissions = $request->input('permissions', []);
        $role->syncPermissions($permissions);

        return redirect()->route('rbac.index')->with('success', 'Hak akses role berhasil diperbarui!');
    }
}
