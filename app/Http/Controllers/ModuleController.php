<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreModuleRequest;
use App\Http\Requests\UpdateModuleRequest;
use App\Models\Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function index(): View
    {
        $modules = Module::query()
            ->latest()
            ->paginate(10);

        return view('pages.master.modules.index', compact('modules'));
    }

    public function create(): View
    {
        return view('pages.master.modules.create');
    }

    public function store(StoreModuleRequest $request): RedirectResponse
    {
        Module::create($request->validated());

        return redirect()
            ->route('master.modules.index')
            ->with('status', 'Module created successfully.');
    }

    public function edit(Module $module): View
    {
        return view('pages.master.modules.edit', compact('module'));
    }

    public function update(UpdateModuleRequest $request, Module $module): RedirectResponse
    {
        $module->update($request->validated());

        return redirect()
            ->route('master.modules.index')
            ->with('status', 'Module updated successfully.');
    }

    public function destroy(Module $module): RedirectResponse
    {
        $module->delete();

        return redirect()
            ->route('master.modules.index')
            ->with('status', 'Module deleted successfully.');
    }
}

