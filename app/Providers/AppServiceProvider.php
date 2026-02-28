<?php

namespace App\Providers;

use App\Models\Module;
use App\Models\SubModule;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureSidebarNavigation();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    /**
     * Share module/sub-module navigation data to sidebar layout.
     */
    protected function configureSidebarNavigation(): void
    {
        View::composer(['layouts.app.sidebar', 'layouts::app.sidebar'], function ($view): void {
            if (! Schema::hasTable('modules') || ! Schema::hasTable('sub_modules')) {
                $view->with('sidebarModules', collect());

                return;
            }

            $modules = Module::query()
                ->orderBy('name')
                ->get(['id', 'name']);

            $subModulesByModule = SubModule::query()
                ->orderBy('name')
                ->get(['id', 'module_id', 'name'])
                ->groupBy('module_id');

            $sidebarModules = $modules
                ->map(function (Module $module) use ($subModulesByModule) {
                    $module->setRelation('subModules', $subModulesByModule->get($module->id, collect()));

                    return $module;
                })
                ->values();

            $view->with('sidebarModules', $sidebarModules);
        });
    }
}
