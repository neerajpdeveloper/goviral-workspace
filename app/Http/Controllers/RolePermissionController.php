<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RolePermissionController extends Controller
{
    /**
     * Display Roles & Permissions Management Page
     */
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    /**
     * Store a new Role
     */
    public function storeRole(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|unique:roles,name|max:255',
            'label' => 'nullable|string|max:255',
        ]);

        $roleName = strtolower(trim($request->name));

        $role = Role::create([
            'name'  => $roleName,
            'slug'  => Str::slug($roleName),
            'label' => $request->label ?? ucfirst($request->name),
        ]);

        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        }

        return back()->with('success', 'New Role created successfully!');
    }

    /**
     * Update permissions assigned to a role
     */
    public function updateRolePermissions(Request $request, Role $role)
    {
        $role->permissions()->sync($request->permissions ?? []);

        return back()->with('success', 'Permissions updated for ' . ucfirst($role->name) . ' role!');
    }

    /**
     * Store a new Permission (Updated with slug & module support)
     */
    public function storePermission(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|unique:permissions,name|max:255',
            'module' => 'nullable|string|max:255',
        ]);

        $permissionName = trim($request->name);

        Permission::create([
            'name'   => ucwords($permissionName),
            'slug'   => Str::slug($permissionName),
            'module' => $request->module ?? 'General',
        ]);

        return back()->with('success', 'New Permission created successfully!');
    }

    /**
     * Update an existing Permission
     */
    public function updatePermission(Request $request, Permission $permission)
    {
        $request->validate([
            'name'   => 'required|string|unique:permissions,name,' . $permission->id . '|max:255',
            'module' => 'nullable|string|max:255',
        ]);

        $permissionName = trim($request->name);

        $permission->update([
            'name'   => ucwords($permissionName),
            'slug'   => Str::slug($permissionName),
            'module' => $request->module ?? $permission->module,
        ]);

        return back()->with('success', 'Permission updated successfully!');
    }

    /**
     * Delete a Permission
     */
    public function destroyPermission(Permission $permission)
    {
        $permission->roles()->detach();
        $permission->delete();

        return back()->with('success', 'Permission deleted successfully!');
    }
}