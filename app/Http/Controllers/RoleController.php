<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->with('permissions')
            ->latest()
            ->paginate(10);

        return view('pages.management.roles.index', compact('roles'));
    }

    public function create(): View
    {
        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('pages.management.roles.create', compact('permissions'));
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $role = Role::create([
            'name' => $request->validated('name'),
            'guard_name' => 'web',
        ]);

        if (!empty($request->validated('permissions'))) {
            $role->syncPermissions($request->collect('permissions')->map(fn ($id) => (int) $id)->toArray());
        }

        return redirect()
            ->route('management.roles.index')
            ->with('status', 'Role created successfully.');
    }

    public function edit(Role $role): View
    {
        if ($role->guard_name !== 'web') {
            abort(404);
        }

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        $rolePermissions = $role->permissions()->pluck('id')->toArray();

        return view('pages.management.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        if ($role->guard_name !== 'web') {
            abort(404);
        }

        $role->update(['name' => $request->validated('name')]);

        if (!empty($request->validated('permissions'))) {
            $role->syncPermissions($request->collect('permissions')->map(fn ($id) => (int) $id)->toArray());
        } else {
            $role->syncPermissions([]);
        }

        return redirect()
            ->route('management.roles.index')
            ->with('status', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->guard_name !== 'web') {
            abort(404);
        }

        // Prevent deletion of built-in roles
        if (in_array($role->name, ['admin', 'staff'])) {
            return redirect()
                ->route('management.roles.index')
                ->with('error', 'Cannot delete built-in roles.');
        }

        $role->delete();

        return redirect()
            ->route('management.roles.index')
            ->with('status', 'Role deleted successfully.');
    }
}
