# Copilot Instructions for `trimandiri`

## Big Picture Architecture
- This is a Laravel 12 + Livewire starter app with Blade/Flux UI components and Vite assets.
- Main business features are currently classic MVC CRUD pages under:
  - `app/Http/Controllers`
  - `app/Http/Requests`
  - `resources/views/pages/**`
- Route organization is domain-first in `routes/web.php`:
  - `master.*` for Module/SubModule data management
  - `management.*` for Permission/Role/User Role management
- Shared UI navigation data is composed in `AppServiceProvider::configureSidebarNavigation()` and injected into sidebar layouts.

## Authorization & Permissions (Critical)
- Authorization uses `spatie/laravel-permission` with route middleware like `permission:module.view`.
- Keep permission naming consistent with existing dot pattern, e.g. `module.create`, `role.edit`, `permission.view`.
- When adding new protected pages, update all three together:
  1. Route middleware in `routes/web.php`
  2. Seeder list in `database/seeders/RoleAndPermissionSeeder.php`
  3. Sidebar visibility in `resources/views/layouts/app/sidebar.blade.php`
- Models and role/permission operations are `guard_name = web` (see `RoleController`, `PermissionController`).

## Data & UI Patterns to Follow
- Controllers return paginated lists (`->paginate(10)`) and redirect with session flash `status`/`error` messages.
- Validation lives in dedicated FormRequest classes in `app/Http/Requests` (do not inline validation in controllers).
- CRUD pages follow consistent structure:
  - `index.blade.php` table + actions + pagination
  - `create.blade.php` and `edit.blade.php` forms with inline `@error`
- Sidebar module/sub-module tree is model-driven from `Module` + `SubModule`; avoid duplicating nav queries in views/controllers.

## Developer Workflows
- Local dev: `composer run dev` (runs Laravel server, queue listener, and Vite concurrently).
- Initial setup: `composer run setup`.
- Tests: `composer test` or `./vendor/bin/pest`.
- Formatting: `composer lint` (Laravel Pint), check-only: `composer lint:check`.
- Common DB auth data refresh after permission changes:
  - `php artisan db:seed --class=RoleAndPermissionSeeder`

## CI/Dependency Notes
- CI requires Flux credentials before install (`composer config http-basic.composer.fluxui.dev ...`), see `.github/workflows/tests.yml` and `lint.yml`.
- Keep frontend/build compatibility with Node 22 used in CI.
- Feature tests use Pest + `RefreshDatabase` by default (`tests/Pest.php`).

## Implementation Guardrails for Agents
- Prefer minimal, targeted edits that match current naming and file layout.
- Reuse existing route names and section prefixes (`master.*`, `management.*`) instead of inventing new ones.
- If adding a management feature, mirror the existing Role/Permission/UserRole structure before introducing new architecture.
