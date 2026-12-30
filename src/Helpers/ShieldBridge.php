<?php

namespace Khoirulaksara\Awrel\Helpers;

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Support\Facades\Schema;

/**
 * Soft integration bridge for bezhansalleh/filament-shield & spatie/laravel-permission.
 *
 * Works gracefully whether Filament Shield is installed or not:
 * - Never breaks panels that do not install Shield.
 * - Automatically enforces Shield page/widget permissions when Shield is active and permissions exist.
 * - Allows AwrelPlugin::withShield() to register FilamentShieldPlugin in a single plugin chain.
 */
class ShieldBridge
{
    public const PLUGIN_CLASS = 'BezhanSalleh\\FilamentShield\\FilamentShieldPlugin';

    public static function isInstalled(): bool
    {
        return class_exists(self::PLUGIN_CLASS);
    }

    public static function registerOnPanel(Panel $panel): bool
    {
        if (! static::isInstalled()) {
            return false;
        }

        try {
            $pluginClass = self::PLUGIN_CLASS;
            $shield = $pluginClass::make();

            if (! $panel->hasPlugin($shield->getId())) {
                $panel->plugin($shield);
            }

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    public static function hasSpatieRoles(mixed $user): bool
    {
        return is_object($user)
            && method_exists($user, 'hasRole')
            && method_exists($user, 'getRoleNames');
    }

    /**
     * @return list<string>
     */
    public static function userRoles(mixed $user): array
    {
        if (! static::hasSpatieRoles($user)) {
            return [];
        }

        try {
            return array_values(array_map('strval', $user->getRoleNames()->all()));
        } catch (\Throwable) {
            return [];
        }
    }

    public static function canAccessPage(string $pageClass): bool
    {
        return static::checkPermission('page', class_basename($pageClass));
    }

    public static function canViewWidget(string $widgetClass): bool
    {
        return static::checkPermission('widget', class_basename($widgetClass));
    }

    private static function checkPermission(string $prefix, string $shortName): bool
    {
        if (! ThemeSettings::isShieldIntegrationEnabled()) {
            return true;
        }

        try {
            $user = Filament::auth()->user();
        } catch (\Throwable) {
            return true;
        }

        if (! $user || ! static::hasSpatieRoles($user)) {
            return true;
        }

        $superAdminRole = ThemeSettings::shieldSuperAdminRole();
        try {
            if ($superAdminRole !== '' && $user->hasRole($superAdminRole)) {
                return true;
            }
        } catch (\Throwable) {
            return true;
        }

        // Check both Shield v3 (page_ThemeSettingsPage) and v4 (View:ThemeSettingsPage) naming conventions.
        $candidates = [
            "{$prefix}_{$shortName}",
            "View:{$shortName}",
        ];

        $existing = static::existingPermissions($candidates);

        // If permissions have not been generated via `php artisan shield:generate` yet,
        // do not lock out authenticated panel users.
        if ($existing === []) {
            return true;
        }

        foreach ($existing as $permission) {
            if (method_exists($user, 'can') && $user->can($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<string>  $names
     * @return list<string>
     */
    private static function existingPermissions(array $names): array
    {
        try {
            $table = (string) config('permission.table_names.permissions', 'permissions');
            if (! Schema::hasTable($table)) {
                return [];
            }

            $permissionModel = config('permission.models.permission', 'Spatie\\Permission\\Models\\Permission');
            if (! is_string($permissionModel) || ! class_exists($permissionModel)) {
                return [];
            }

            return array_values(
                $permissionModel::query()
                    ->whereIn('name', $names)
                    ->pluck('name')
                    ->map(fn ($n): string => (string) $n)
                    ->all()
            );
        } catch (\Throwable) {
            return [];
        }
    }
}
