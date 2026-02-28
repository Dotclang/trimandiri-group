<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(): View
    {
        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->latest()
            ->paginate(10);

        return view('pages.management.permissions.index', compact('permissions'));
    }

    public function create(): View
    {
        return view('pages.management.permissions.create');
    }

    public function store(StorePermissionRequest $request): RedirectResponse
    {
        Permission::create([
            'name' => $request->validated('name'),
            'guard_name' => 'web',
        ]);

        return redirect()
            ->route('management.permissions.index')
            ->with('status', 'Permission created successfully.');
    }

    public function edit(Permission $permission): View
    {
        if ($permission->guard_name !== 'web') {
            abort(404);
        }

        return view('pages.management.permissions.edit', compact('permission'));
    }

    public function update(UpdatePermissionRequest $request, Permission $permission): RedirectResponse
    {
        if ($permission->guard_name !== 'web') {
            abort(404);
        }

        $permission->update([
            'name' => $request->validated('name'),
        ]);

        return redirect()
            ->route('management.permissions.index')
            ->with('status', 'Permission updated successfully.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        if ($permission->guard_name !== 'web') {
            abort(404);
        }

        $permission->delete();

        return redirect()
            ->route('management.permissions.index')
            ->with('status', 'Permission deleted successfully.');
    }
}
