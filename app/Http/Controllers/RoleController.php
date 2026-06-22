<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        return view('roles', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all()->filter(function($perm) {
            return !preg_match('/^(login|logout|register|password\.|user-profile-information|user-password|two-factor|livewire|sanctum|profile|api-tokens|email|verification|session|terms|privacy)/', $perm->name);
        });

        // Group permissions by category
        $groupedPermissions = $permissions->groupBy(function($permission) {
            $parts = explode('.', $permission->name);
            return $parts[0]; // First part is the category
        })->sortKeys();

        return view('roles.create', compact('permissions', 'groupedPermissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Rol creado exitosamente.');
    }

    public function show(Role $role)
    {
        $role->load('permissions');
        return view('roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all()->filter(function($perm) {
            return !preg_match('/^(login|logout|register|password\.|user-profile-information|user-password|two-factor|livewire|sanctum|profile|api-tokens|email|verification|session|terms|privacy)/', $perm->name);
        });

        // Group permissions by category
        $groupedPermissions = $permissions->groupBy(function($permission) {
            $parts = explode('.', $permission->name);
            return $parts[0]; // First part is the category
        })->sortKeys();

        $role->load('permissions');
        return view('roles.edit', compact('role', 'permissions', 'groupedPermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id,
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.index')->with('success', 'Rol actualizado exitosamente.');
    }

    public function destroy($id)
    {
        try {
            // Check if the role is assigned to any user using the pivot table
            $userCount = DB::table('model_has_roles')
                ->where('role_id', $id)
                ->where('model_type', 'App\Models\User')
                ->count();

            if ($userCount > 0) {
                return redirect()->route('roles.index')->with('error', 'No se puede eliminar el rol porque está asignado a uno o más usuarios.');
            }

            // Remove all permissions from the role using the pivot table
            DB::table('role_has_permissions')
                ->where('role_id', $id)
                ->delete();

            // Delete the role using DB to avoid relationship issues
            DB::table('roles')
                ->where('id', $id)
                ->delete();

            // Clear the permission cache
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

            return redirect()->route('roles.index')->with('success', 'Rol eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('roles.index')->with('error', 'Error al eliminar el rol: ' . $e->getMessage());
        }
    }
}
