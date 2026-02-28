<x-layouts::app :title="__('Edit Sub-Module')">
    <div class="mx-auto w-full max-w-3xl p-4 sm:p-6 lg:p-8">
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-zinc-900 dark:text-zinc-100">Edit Sub-Module</h1>
            <p class="text-sm text-zinc-600 dark:text-zinc-400">Update sub-module data.</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <form method="POST" action="{{ route('master.subModules.update', $subModule) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="module_id" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Module</label>
                    <select id="module_id" name="module_id" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-zinc-500 focus:outline-none dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-100" required>
                        <option value="">Select module</option>
                        @foreach ($modules as $module)
                            <option value="{{ $module->id }}" @selected(old('module_id', $subModule->module_id) == $module->id)>{{ $module->name }}</option>
                        @endforeach
                    </select>
                    @error('module_id')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Sub-Module Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $subModule->name) }}" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-zinc-500 focus:outline-none dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-100" required>
                    @error('name')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Description</label>
                    <textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-zinc-500 focus:outline-none dark:border-zinc-600 dark:bg-zinc-800 dark:text-zinc-100">{{ old('description', $subModule->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700 dark:bg-zinc-100 dark:text-zinc-900 dark:hover:bg-zinc-300">Update</button>
                    <a href="{{ route('master.subModules.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:border-zinc-600 dark:text-zinc-200 dark:hover:bg-zinc-800">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
