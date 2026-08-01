<?php

namespace App\Http\Controllers\Rbac;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $totalRole = Role::count();
        $totalPermission = Permission::count();
        $totalUser = User::count();
        $totalAssignment = User::has('roles')->count();
        
        $roles = Role::orderBy('name', 'asc')->get();
        $permissions = Permission::orderBy('name', 'asc')->get();
        $users = User::with('roles')->orderBy('name', 'asc')->get();
        
        return view('internal.rbac.index', compact('totalRole', 'totalPermission', 'totalUser', 'totalAssignment', 'roles', 'permissions', 'users'));
    }

    public function create()
    {
        return view('internal.rbac.role.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah terdaftar.',
        ]);

        Role::create([
            'name' => $request->name,
            'guard_name' => 'web'
        ]);

        return redirect()->route('rbac.index')->with('success', 'Role berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $role = Role::findById($id);
        if ($role->name === 'Super-Admin') {
            return redirect()->route('rbac.index')->with('error', 'Role Super-Admin tidak dapat diubah!');
        }
        return view('internal.rbac.role.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findById($id);
        if ($role->name === 'Super-Admin') {
            return redirect()->route('rbac.index')->with('error', 'Role Super-Admin tidak dapat diubah!');
        }

        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah terdaftar.',
        ]);

        $role->update([
            'name' => $request->name,
        ]);

        return redirect()->route('rbac.index')->with('success', 'Role berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $role = Role::findById($id);
        if ($role->name === 'Super-Admin') {
            return redirect()->route('rbac.index')->with('error', 'Role Super-Admin tidak dapat dihapus!');
        }
        
        // Check if role is assigned to any user
        if ($role->users()->exists()) {
            return redirect()->route('rbac.index')->with('error', 'Gagal menghapus! Role masih digunakan oleh user.');
        }

        $role->delete();

        return redirect()->route('rbac.index')->with('success', 'Role berhasil dihapus!');
    }

    public function updateUserRole(Request $request, $id)
    {
        $request->validate([
            'role_ids' => 'nullable|array',
            'role_ids.*' => 'exists:roles,id',
        ], [
            'role_ids.*.exists' => 'Role tidak ditemukan.',
        ]);

        $user = User::findOrFail($id);

        if ($user->email === 'superadmin@gmail.com') {
            return redirect()->route('rbac.index')->with('error', 'Role Super-Admin tidak dapat diubah!');
        }

        $roleNames = Role::whereIn('id', $request->input('role_ids', []))->pluck('name')->toArray();
        $user->syncRoles($roleNames);

        return redirect()->route('rbac.index')->with('success', 'Role pengguna berhasil diperbarui!');
    }
}
