<x-layouts::app :title="__('Assign Roles to User')">
    <div class="mx-auto w-full max-w-3xl p-4 sm:p-6 lg:p-8">
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-zinc-900 dark:text-zinc-100">Assign Roles to {{ $user->name }}</h1>
            <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ $user->email }}</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <form method="POST" action="{{ route('management.users.roles.update', $user) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="mb-3 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Select Roles</label>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($roles as $role)
                            <label class="flex items-center gap-3">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" @checked(in_array($role->id, old('roles', $userRoles))) class="h-4 w-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-500 dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-100">
                                <div class="flex-1">
                                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ ucfirst($role->name) }}</span>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $role->permissions->count() }} permission{{ $role->permissions->count() !== 1 ? 's' : '' }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('roles')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800/50">
                    <h4 class="mb-3 text-sm font-medium text-zinc-800 dark:text-zinc-200">Role Permissions Summary</h4>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($roles as $role)
                            <div class="text-xs">
                                <p class="font-medium text-zinc-700 dark:text-zinc-300">{{ ucfirst($role->name) }}</p>
                                <div class="mt-1 flex flex-wrap gap-1">
                                    @forelse ($role->permissions as $permission)
                                        <span class="inline-flex items-center rounded bg-zinc-200 px-2 py-0.5 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-300">{{ $permission->name }}</span>
                                    @empty
                                        <span class="text-zinc-500 dark:text-zinc-400">No permissions</span>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-300">Save Roles</button>
                    <a href="{{ route('management.users.roles.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-600 dark:text-zinc-200 dark:hover:bg-zinc-800">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
