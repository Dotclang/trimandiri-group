<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubModuleRequest;
use App\Http\Requests\UpdateSubModuleRequest;
use App\Models\Module;
use App\Models\SubModule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubModuleController extends Controller
{
    public function index(Request $request): View
    {
        $moduleId = $request->integer('module_id') ?: null;
        $subModuleId = $request->integer('sub_module_id') ?: null;

        $subModules = SubModule::query()
            ->with('module')
            ->when($moduleId, fn ($query) => $query->where('module_id', $moduleId))
            ->when($subModuleId, fn ($query) => $query->whereKey($subModuleId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pages.master.sub-modules.index', compact('subModules', 'moduleId', 'subModuleId'));
    }

    public function create(): View
    {
        $modules = Module::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('pages.master.sub-modules.create', compact('modules'));
    }

    public function store(StoreSubModuleRequest $request): RedirectResponse
    {
        SubModule::create($request->validated());

        return redirect()
            ->route('master.subModules.index')
            ->with('status', 'Sub-module created successfully.');
    }

    public function edit(SubModule $subModule): View
    {
        $modules = Module::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('pages.master.sub-modules.edit', compact('subModule', 'modules'));
    }

    public function update(UpdateSubModuleRequest $request, SubModule $subModule): RedirectResponse
    {
        $subModule->update($request->validated());

        return redirect()
            ->route('master.subModules.index')
            ->with('status', 'Sub-module updated successfully.');
    }

    public function destroy(SubModule $subModule): RedirectResponse
    {
        $subModule->delete();

        return redirect()
            ->route('master.subModules.index')
            ->with('status', 'Sub-module deleted successfully.');
    }
}
