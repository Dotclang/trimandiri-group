<?php

use App\Http\Controllers\ModuleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SubModuleController;
use App\Http\Controllers\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::prefix('master')->name('master.')->group(function () {
        Route::get('modules', [ModuleController::class, 'index'])
            ->middleware('permission:module.view')
            ->name('modules.index');
        Route::get('modules/create', [ModuleController::class, 'create'])
            ->middleware('permission:module.create')
            ->name('modules.create');
        Route::post('modules', [ModuleController::class, 'store'])
            ->middleware('permission:module.create')
            ->name('modules.store');
        Route::get('modules/{module}/edit', [ModuleController::class, 'edit'])
            ->middleware('permission:module.edit')
            ->name('modules.edit');
        Route::put('modules/{module}', [ModuleController::class, 'update'])
            ->middleware('permission:module.edit')
            ->name('modules.update');
        Route::delete('modules/{module}', [ModuleController::class, 'destroy'])
            ->middleware('permission:module.delete')
            ->name('modules.destroy');

        Route::get('sub-modules', [SubModuleController::class, 'index'])
            ->middleware('permission:sub-module.view')
            ->name('subModules.index');
        Route::get('sub-modules/create', [SubModuleController::class, 'create'])
            ->middleware('permission:sub-module.create')
            ->name('subModules.create');
        Route::post('sub-modules', [SubModuleController::class, 'store'])
            ->middleware('permission:sub-module.create')
            ->name('subModules.store');
        Route::get('sub-modules/{subModule}/edit', [SubModuleController::class, 'edit'])
            ->middleware('permission:sub-module.edit')
            ->name('subModules.edit');
        Route::put('sub-modules/{subModule}', [SubModuleController::class, 'update'])
            ->middleware('permission:sub-module.edit')
            ->name('subModules.update');
        Route::delete('sub-modules/{subModule}', [SubModuleController::class, 'destroy'])
            ->middleware('permission:sub-module.delete')
            ->name('subModules.destroy');
    });

    Route::prefix('management')->name('management.')->group(function () {
        Route::get('permissions', [PermissionController::class, 'index'])
            ->middleware('permission:permission.view')
            ->name('permissions.index');
        Route::get('permissions/create', [PermissionController::class, 'create'])
            ->middleware('permission:permission.create')
            ->name('permissions.create');
        Route::post('permissions', [PermissionController::class, 'store'])
            ->middleware('permission:permission.create')
            ->name('permissions.store');
        Route::get('permissions/{permission}/edit', [PermissionController::class, 'edit'])
            ->middleware('permission:permission.edit')
            ->name('permissions.edit');
        Route::put('permissions/{permission}', [PermissionController::class, 'update'])
            ->middleware('permission:permission.edit')
            ->name('permissions.update');
        Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])
            ->middleware('permission:permission.delete')
            ->name('permissions.destroy');

        Route::get('roles', [RoleController::class, 'index'])
            ->middleware('permission:role.view')
            ->name('roles.index');
        Route::get('roles/create', [RoleController::class, 'create'])
            ->middleware('permission:role.create')
            ->name('roles.create');
        Route::post('roles', [RoleController::class, 'store'])
            ->middleware('permission:role.create')
            ->name('roles.store');
        Route::get('roles/{role}/edit', [RoleController::class, 'edit'])
            ->middleware('permission:role.edit')
            ->name('roles.edit');
        Route::put('roles/{role}', [RoleController::class, 'update'])
            ->middleware('permission:role.edit')
            ->name('roles.update');
        Route::delete('roles/{role}', [RoleController::class, 'destroy'])
            ->middleware('permission:role.delete')
            ->name('roles.destroy');

        Route::get('users/roles', [UserRoleController::class, 'index'])
            ->middleware('permission:role.edit')
            ->name('users.roles.index');
        Route::get('users/{user}/roles/edit', [UserRoleController::class, 'edit'])
            ->middleware('permission:role.edit')
            ->name('users.roles.edit');
        Route::put('users/{user}/roles', [UserRoleController::class, 'update'])
            ->middleware('permission:role.edit')
            ->name('users.roles.update');
    });
});

require __DIR__.'/settings.php';
