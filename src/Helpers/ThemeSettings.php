<?php

namespace Khoirulaksara\Awrel\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Khoirulaksara\Awrel\Models\AwrelSetting;

/**
 * Central helper for reading and persisting Awrel theme settings.
 *
 * Reads from the database settings table with a fallback to config defaults.
 * Results are cached both in-memory (per request) and in Laravel's cache store,
 * with automatic invalidation on every write.
 */
class ThemeSettings
{
    private const CACHE_KEY = 'awrel_settings';

    private const CACHE_TTL_SECONDS = 300;

    /** @var list<string> */
    private const ALLOWED_KEYS = [
        'favicon_spinner',
        'sticky_table_actions',
        'loading_bar',
        'spa_mode',
        'spa_prefetch',
        'page_transition',
        'button_submit_loading',
        'unsaved_changes_guard',
        'zen_mode',
        'keyboard_shortcuts',
        'quick_theme_switcher',
        'scroll_to_top',
        'offline_banner',
        'toast_countdown',
        'environment_badge',
        'table_striped_rows',
        'table_hover_highlight',
        'click_to_copy_feedback',
        'floating_customizer',
        'command_palette',
        'ambient_gradient',
        'saved_table_views',
        'pinned_favorites',
        'primary_color',
        'font_family',
        'border_radius',
        'density',
        'topbar_style',
        'card_style',
        'sidebar_active_style',
        'sidebar_width',
        'brand_name',
        'site_tagline',
        'meta_description',
        'support_email',
        'contact_phone',
        'logo_path',
        'logo_monochrome_topbar',
        'favicon_path',
        'announcement_enabled',
        'announcement_text',
        'announcement_color',
        'announcement_dismissible',
        'footer_text',
        'custom_css',
        'login_layout',
        'login_background_color',
        'login_background_image',
        'layout_variant',
        'boxed_layout',
        'sidebar_position',
    ];

    /** @var array<string, mixed>|null */
    private static ?array $settings = null;

    /**
     * Override settings in-memory for the current request.
     *
     * @param  array<string, mixed>  $settings
     */
    public static function setOverride(array $settings): void
    {
        static::$settings = array_merge(static::all(), $settings);
    }

    /**
     * Get default settings from config (excluding presets metadata).
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        $config = config('awrel', []);
        unset($config['presets']);

        return $config;
    }

    /**
     * Get all settings (merged DB values over config defaults).
     *
     * @return array<string, mixed>
     */
    public static function all(): array
    {
        if (static::$settings !== null) {
            return static::$settings;
        }

        $defaults = static::defaults();

        try {
            $cached = Cache::get(self::CACHE_KEY);
            if (is_array($cached)) {
                return static::$settings = array_merge($defaults, $cached);
            }
        } catch (\Throwable) {
            // Cache facade/store unavailable during early bootstrap or unit tests.
        }

        try {
            $record = AwrelSetting::record();
            $db = is_array($record->settings) ? $record->settings : [];
            Cache::put(self::CACHE_KEY, $db, self::CACHE_TTL_SECONDS);

            return static::$settings = array_merge($defaults, $db);
        } catch (\Throwable) {
            // Table may not exist yet (fresh install, before first migration).
            // Intentionally do not persist this fallback to Cache.
            return static::$settings = $defaults;
        }
    }

    /**
     * Get a single setting value.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return static::all()[$key] ?? $default;
    }

    /**
     * Save settings to the database and invalidate all caches.
     *
     * @param  array<string, mixed>  $settings
     */
    public static function save(array $settings): void
    {
        $filtered = array_intersect_key($settings, array_flip(self::ALLOWED_KEYS));
        $record = AwrelSetting::record();
        $merged = array_merge($record->settings ?? [], $filtered);

        $record->update(['settings' => $merged]);

        static::flush();
    }

    /**
     * Reset all settings back to config defaults.
     */
    public static function reset(): void
    {
        $record = AwrelSetting::record();
        $record->update(['settings' => static::defaults()]);

        static::flush();
    }

    /**
     * Apply a curated preset by key and persist it.
     */
    public static function applyPreset(string $presetKey): bool
    {
        $preset = static::presets()[$presetKey] ?? null;

        if (! is_array($preset)) {
            return false;
        }

        static::save($preset);

        return true;
    }

    /**
     * Export current theme settings as a formatted JSON string.
     */
    public static function exportJson(): string
    {
        $exportable = array_intersect_key(static::all(), array_flip(self::ALLOWED_KEYS));

        return (string) json_encode($exportable, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Import theme settings from a JSON string (strictly filtered to allowed keys).
     */
    public static function importJson(string $json): bool
    {
        try {
            $decoded = json_decode($json, true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return false;
        }

        if (! is_array($decoded)) {
            return false;
        }

        $filtered = array_intersect_key($decoded, array_flip(self::ALLOWED_KEYS));

        if ($filtered === []) {
            return false;
        }

        static::save($filtered);

        return true;
    }

    /**
     * Remove a single key from settings.
     */
    public static function forget(string $key): void
    {
        $record = AwrelSetting::record();
        $current = $record->settings ?? [];
        unset($current[$key]);
        $record->update(['settings' => $current]);

        static::flush();
    }

    /**
     * Flush both in-memory and persistent caches.
     */
    public static function flush(): void
    {
        static::$settings = null;

        try {
            Cache::forget(self::CACHE_KEY);
        } catch (\Throwable) {
            // Cache store unavailable in early bootstrap / minimal test env.
        }
    }

    /**
     * Get all defined theme presets from config.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function presets(): array
    {
        return config('awrel.presets', []);
    }

    /*
    |--------------------------------------------------------------------------
    | Convenience Getters — General & Micro-interactions
    |--------------------------------------------------------------------------
    */

    public static function isFaviconSpinnerEnabled(): bool
    {
        return (bool) static::get('favicon_spinner', false);
    }

    public static function isStickyTableActionsEnabled(): bool
    {
        return (bool) static::get('sticky_table_actions', false);
    }

    public static function isLoadingBarEnabled(): bool
    {
        return (bool) static::get('loading_bar', true);
    }

    public static function isSpaModeEnabled(): bool
    {
        return (bool) static::get('spa_mode', false);
    }

    public static function isSpaPrefetchEnabled(): bool
    {
        return (bool) static::get('spa_prefetch', false);
    }

    public static function isPageTransitionEnabled(): bool
    {
        return (bool) static::get('page_transition', true);
    }

    public static function isButtonSubmitLoadingEnabled(): bool
    {
        return (bool) static::get('button_submit_loading', true);
    }

    public static function isUnsavedChangesGuardEnabled(): bool
    {
        return (bool) static::get('unsaved_changes_guard', true);
    }

    public static function isZenModeEnabled(): bool
    {
        return (bool) static::get('zen_mode', true);
    }

    public static function isKeyboardShortcutsEnabled(): bool
    {
        return (bool) static::get('keyboard_shortcuts', true);
    }

    public static function isQuickThemeSwitcherEnabled(): bool
    {
        return (bool) static::get('quick_theme_switcher', true);
    }

    public static function isScrollToTopEnabled(): bool
    {
        return (bool) static::get('scroll_to_top', true);
    }

    public static function isOfflineBannerEnabled(): bool
    {
        return (bool) static::get('offline_banner', true);
    }

    public static function isToastCountdownEnabled(): bool
    {
        return (bool) static::get('toast_countdown', true);
    }

    public static function isEnvironmentBadgeEnabled(): bool
    {
        return (bool) static::get('environment_badge', true);
    }

    public static function isTableStripedRowsEnabled(): bool
    {
        return (bool) static::get('table_striped_rows', false);
    }

    public static function isTableHoverHighlightEnabled(): bool
    {
        return (bool) static::get('table_hover_highlight', true);
    }

    public static function isClickToCopyFeedbackEnabled(): bool
    {
        return (bool) static::get('click_to_copy_feedback', true);
    }

    public static function isFloatingCustomizerEnabled(): bool
    {
        return (bool) static::get('floating_customizer', true);
    }

    public static function isCommandPaletteEnabled(): bool
    {
        return (bool) static::get('command_palette', true);
    }

    public static function isAmbientGradientEnabled(): bool
    {
        return (bool) static::get('ambient_gradient', true);
    }

    public static function isSavedTableViewsEnabled(): bool
    {
        return (bool) static::get('saved_table_views', true);
    }

    public static function isPinnedFavoritesEnabled(): bool
    {
        return (bool) static::get('pinned_favorites', true);
    }

    /*
    |--------------------------------------------------------------------------
    | Convenience Getters — Announcement, Footer & Custom CSS
    |--------------------------------------------------------------------------
    */

    public static function isAnnouncementEnabled(): bool
    {
        return (bool) static::get('announcement_enabled', false);
    }

    public static function announcementText(): ?string
    {
        $text = static::get('announcement_text');

        return is_string($text) && trim($text) !== '' ? trim($text) : null;
    }

    public static function announcementColor(): string
    {
        $color = (string) static::get('announcement_color', 'primary');

        return in_array($color, ['primary', 'info', 'success', 'warning', 'danger'], true)
            ? $color
            : 'primary';
    }

    public static function isAnnouncementDismissible(): bool
    {
        return (bool) static::get('announcement_dismissible', true);
    }

    public static function footerText(): ?string
    {
        $text = static::get('footer_text');

        return is_string($text) && trim($text) !== '' ? trim($text) : null;
    }

    public static function customCss(): ?string
    {
        $css = static::get('custom_css');

        return is_string($css) && trim($css) !== '' ? $css : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Convenience Getters — Appearance & Surfaces
    |--------------------------------------------------------------------------
    */

    public static function primaryColor(): string
    {
        return (string) static::get('primary_color', '#f59e0b');
    }

    public static function fontFamily(): string
    {
        return (string) static::get('font_family', 'Plus Jakarta Sans');
    }

    public static function borderRadius(): string
    {
        return (string) static::get('border_radius', '2xl');
    }

    public static function density(): string
    {
        $value = (string) static::get('density', 'comfortable');

        return in_array($value, ['compact', 'comfortable', 'spacious'], true)
            ? $value
            : 'comfortable';
    }

    public static function topbarStyle(): string
    {
        $value = (string) static::get('topbar_style', 'glass');

        return in_array($value, ['glass', 'solid', 'minimal'], true)
            ? $value
            : 'glass';
    }

    public static function cardStyle(): string
    {
        $value = (string) static::get('card_style', 'elevated');

        return in_array($value, ['elevated', 'bordered', 'glass'], true)
            ? $value
            : 'elevated';
    }

    public static function sidebarActiveStyle(): string
    {
        $value = (string) static::get('sidebar_active_style', 'left-bar');

        return in_array($value, ['pill', 'left-bar', 'soft-glow'], true)
            ? $value
            : 'left-bar';
    }

    /*
    |--------------------------------------------------------------------------
    | Convenience Getters — Branding
    |--------------------------------------------------------------------------
    */

    public static function brandName(): ?string
    {
        $name = static::get('brand_name');

        return is_string($name) && trim($name) !== '' ? trim($name) : null;
    }

    public static function siteTagline(): ?string
    {
        $val = static::get('site_tagline');

        return is_string($val) && trim($val) !== '' ? trim($val) : null;
    }

    public static function metaDescription(): ?string
    {
        $val = static::get('meta_description');

        return is_string($val) && trim($val) !== '' ? trim($val) : null;
    }

    public static function supportEmail(): ?string
    {
        $val = static::get('support_email');

        return is_string($val) && trim($val) !== '' ? trim($val) : null;
    }

    public static function contactPhone(): ?string
    {
        $val = static::get('contact_phone');

        return is_string($val) && trim($val) !== '' ? trim($val) : null;
    }

    public static function isLogoMonochromeTopbar(): bool
    {
        return (bool) static::get('logo_monochrome_topbar', false);
    }

    public static function faviconPath(): ?string
    {
        $path = static::get('favicon_path');

        return is_string($path) && $path !== '' ? $path : null;
    }

    public static function faviconUrl(): ?string
    {
        return static::publicStorageUrl(static::faviconPath());
    }

    public static function logoPath(): ?string
    {
        $path = static::get('logo_path');

        return is_string($path) && $path !== '' ? $path : null;
    }

    public static function logoUrl(): ?string
    {
        return static::publicStorageUrl(static::logoPath());
    }

    /*
    |--------------------------------------------------------------------------
    | Convenience Getters — Login Page
    |--------------------------------------------------------------------------
    */

    public static function loginLayout(): string
    {
        return (string) static::get('login_layout', 'centered');
    }

    public static function loginBackgroundColor(): ?string
    {
        $color = static::get('login_background_color');

        return is_string($color) && $color !== '' ? $color : null;
    }

    public static function loginBackgroundImagePath(): ?string
    {
        $path = static::get('login_background_image');

        return is_string($path) && $path !== '' ? $path : null;
    }

    public static function loginBackgroundImageUrl(): ?string
    {
        return static::publicStorageUrl(static::loginBackgroundImagePath());
    }

    private static function publicStorageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        try {
            $disk = Storage::disk('public');
            $url = $disk->url($path);
            $fullPath = $disk->path($path);

            if (is_file($fullPath)) {
                $mtime = @filemtime($fullPath);
                if (is_int($mtime)) {
                    $separator = str_contains($url, '?') ? '&' : '?';

                    return $url.$separator.'v='.$mtime;
                }
            }

            return $url;
        } catch (\Throwable) {
            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Convenience Getters — Layout Variants
    |--------------------------------------------------------------------------
    */

    public static function layoutVariant(): string
    {
        return (string) static::get('layout_variant', 'sidebar');
    }

    public static function isHorizontalNavigation(): bool
    {
        return static::layoutVariant() === 'horizontal';
    }

    public static function isBoxedLayout(): bool
    {
        return (bool) static::get('boxed_layout', false);
    }

    public static function sidebarWidth(): int
    {
        $raw = static::get('sidebar_width');
        $width = is_numeric($raw) ? (int) $raw : 256;

        return max(180, min(400, $width));
    }

    public static function sidebarPosition(): string
    {
        return (string) static::get('sidebar_position', 'left');
    }

    public static function isSidebarRight(): bool
    {
        return static::sidebarPosition() === 'right';
    }
}
