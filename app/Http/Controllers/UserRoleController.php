<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->with('roles')
            ->latest()
            ->paginate(10);

        return view('pages.management.users.roles.index', compact('users'));
    }

    public function edit(User $user): View
    {
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        $userRoles = $user->roles()->pluck('id')->toArray();

        return view('pages.management.users.roles.edit', compact('user', 'roles', 'userRoles'));
    }

    public function update(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        if (!empty($request->validated('roles'))) {
            $user->syncRoles($request->collect('roles')->map(fn ($id) => (int) $id)->toArray());
        } else {
            $user->syncRoles([]);
        }

        return redirect()
            ->route('management.users.roles.index')
            ->with('status', 'User roles updated successfully.');
    }
}
