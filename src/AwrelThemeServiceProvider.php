<?php

namespace Khoirulaksara\Awrel;

use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Khoirulaksara\Awrel\Helpers\AwrelActivity;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Helpers\UserPreferences;
use Khoirulaksara\Awrel\Models\AwrelTableView;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class AwrelThemeServiceProvider extends PackageServiceProvider
{
    public static string $name = 'awrel';

    public static string $viewNamespace = 'awrel';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasCommands($this->getCommands())
            ->hasConfigFile()
            ->hasViews(static::$viewNamespace);
    }

    public function packageBooted(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'awrel-migrations');

            $this->publishes([
                __DIR__.'/../public' => public_path('vendor/awrel'),
            ], 'awrel-public');

            // Register assets in console ONLY so `php artisan filament:assets` can publish them.
            // On web requests, assets are registered lazily per-panel inside AwrelPlugin::boot()
            // so panels that do not enable AwrelPlugin receive zero Awrel CSS/JS side-effects.
            FilamentAsset::register(
                static::assets(),
                static::assetPackageName(),
            );
        }

        $this->registerStudioRoutes();

        if (config('awrel.audit_auth_events', true)) {
            $this->registerActivityListeners();
        }
    }

    public static function assetPackageName(): string
    {
        return 'khoirulaksara/awrel';
    }

    /**
     * @return array<Asset>
     */
    public static function assets(bool $includeScripts = true): array
    {
        $assets = [
            Css::make(
                'awrel-styles',
                __DIR__.'/../resources/css/filament/admin/theme.css',
            ),
        ];

        if ($includeScripts) {
            $assets[] = Js::make(
                'awrel-scripts',
                __DIR__.'/../resources/js/dist/index.js',
            );
            $assets[] = AlpineComponent::make(
                'awrel-color-picker',
                __DIR__.'/../resources/js/dist/components/color-picker.js',
            );
            $assets[] = AlpineComponent::make(
                'awrel-range-slider',
                __DIR__.'/../resources/js/dist/components/range-slider.js',
            );
            $assets[] = AlpineComponent::make(
                'awrel-settings-tabs',
                __DIR__.'/../resources/js/dist/components/settings-tabs.js',
            );
        }

        return $assets;
    }

    protected function registerActivityListeners(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            $user = $event->user;
            AwrelActivity::log(
                event: 'auth.login',
                description: 'User signed in to the panel.',
                userId: $user?->getAuthIdentifier() ? (int) $user->getAuthIdentifier() : null,
                userName: $user?->name ?? $user?->email ?? null,
            );
        });

        Event::listen(Logout::class, function (Logout $event): void {
            $user = $event->user;
            AwrelActivity::log(
                event: 'auth.logout',
                description: 'User signed out.',
                userId: $user?->getAuthIdentifier() ? (int) $user->getAuthIdentifier() : null,
                userName: $user?->name ?? $user?->email ?? null,
            );
        });

        Event::listen(Failed::class, function (Failed $event): void {
            $identifier = $event->credentials['email'] ?? $event->credentials['username'] ?? 'unknown';
            AwrelActivity::log(
                event: 'auth.failed',
                description: "Failed login attempt for {$identifier}.",
                userName: is_string($identifier) ? $identifier : null,
            );
        });
    }

    protected function registerStudioRoutes(): void
    {
        Route::middleware(['web', 'auth'])
            ->prefix('awrel/theme-studio')
            ->group(function (): void {
                Route::post('/save', function (Request $request): JsonResponse {
                    $payload = $request->only([
                        'primary_color',
                        'font_family',
                        'border_radius',
                        'density',
                        'topbar_style',
                        'card_style',
                        'sidebar_active_style',
                        'sidebar_width',
                    ]);

                    if ($payload !== []) {
                        ThemeSettings::save($payload);
                        AwrelActivity::log('theme.studio_updated', 'Updated theme via Awrel Theme Studio.', $payload);
                    }

                    return response()->json([
                        'saved' => true,
                        'settings' => ThemeSettings::all(),
                    ]);
                })->name('awrel.theme-studio.save');

                Route::post('/reset', function (): JsonResponse {
                    ThemeSettings::reset();
                    AwrelActivity::log('theme.reset', 'Reset Awrel theme to default settings.');

                    return response()->json([
                        'reset' => true,
                        'settings' => ThemeSettings::all(),
                    ]);
                })->name('awrel.theme-studio.reset');
            });

        Route::middleware(['web', 'auth'])
            ->prefix('awrel/table-views')
            ->group(function (): void {
                Route::get('/', function (Request $request): JsonResponse {
                    if (! Schema::hasTable('awrel_table_views')) {
                        return response()->json(['views' => []]);
                    }

                    $path = trim((string) $request->query('path', ''));
                    $userId = (int) Auth::id();

                    $views = AwrelTableView::query()
                        ->where('resource_path', $path)
                        ->where(function ($query) use ($userId): void {
                            $query->where('user_id', $userId)->orWhere('is_shared', true);
                        })
                        ->orderBy('name')
                        ->get(['id', 'name', 'query_string', 'is_shared', 'user_id']);

                    return response()->json(['views' => $views]);
                })->name('awrel.table-views.index');

                Route::post('/', function (Request $request): JsonResponse {
                    if (! Schema::hasTable('awrel_table_views')) {
                        return response()->json(['error' => 'Table not migrated'], 422);
                    }

                    $validated = $request->validate([
                        'resource_path' => ['required', 'string', 'max:255'],
                        'name' => ['required', 'string', 'max:80'],
                        'query_string' => ['nullable', 'string', 'max:4000'],
                        'is_shared' => ['sometimes', 'boolean'],
                    ]);

                    $view = AwrelTableView::query()->create([
                        'user_id' => (int) Auth::id(),
                        'resource_path' => $validated['resource_path'],
                        'name' => trim($validated['name']),
                        'query_string' => (string) ($validated['query_string'] ?? ''),
                        'is_shared' => (bool) ($validated['is_shared'] ?? false),
                    ]);

                    AwrelActivity::log('table.view_saved', "Saved table view \"{$view->name}\" on {$view->resource_path}.");

                    return response()->json(['view' => $view], 201);
                })->name('awrel.table-views.store');

                Route::delete('/{id}', function (int $id): JsonResponse {
                    if (! Schema::hasTable('awrel_table_views')) {
                        return response()->json(['deleted' => false], 404);
                    }

                    $deleted = AwrelTableView::query()
                        ->where('id', $id)
                        ->where('user_id', (int) Auth::id())
                        ->delete();

                    return response()->json(['deleted' => $deleted > 0]);
                })->name('awrel.table-views.destroy');
            });

        Route::middleware(['web', 'auth'])
            ->prefix('awrel/user-preferences')
            ->group(function (): void {
                Route::get('/', function (): JsonResponse {
                    return response()->json([
                        'enabled' => ThemeSettings::isPerUserPreferencesEnabled(),
                        'preferences' => UserPreferences::all(),
                    ]);
                })->name('awrel.user-preferences.index');

                Route::post('/', function (Request $request): JsonResponse {
                    if (! ThemeSettings::isPerUserPreferencesEnabled()) {
                        return response()->json(['saved' => false, 'message' => 'Per-user preferences are disabled.'], 403);
                    }

                    $payload = $request->only(UserPreferences::ALLOWED_KEYS);
                    if ($payload !== []) {
                        UserPreferences::save($payload);
                    }

                    return response()->json([
                        'saved' => true,
                        'preferences' => UserPreferences::all(),
                    ]);
                })->name('awrel.user-preferences.save');

                Route::delete('/', function (): JsonResponse {
                    UserPreferences::reset();

                    return response()->json([
                        'reset' => true,
                        'preferences' => [],
                    ]);
                })->name('awrel.user-preferences.reset');
            });
    }

    /**
     * @return array<class-string>
     */
    protected function getCommands(): array
    {
        return [
            Commands\AwrelInstallCommand::class,
            Commands\AwrelUninstallCommand::class,
            Commands\AwrelDoctorCommand::class,
        ];
    }
}
