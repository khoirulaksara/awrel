<p align="center">
    <img src="assets/logo-awrel.svg" alt="Awrel Logo" width="140" height="auto">
</p>

# Awrel

![Awrel Banner](assets/awrel-banner.png)

A panel-scoped theme and admin utility plugin for **Filament v5** and **Laravel 11.28+ / 12.x / 13.x**.

## Requirements

- PHP 8.2+
- Laravel 11.28+, 12.x, or 13.x
- Filament 5.x
- Livewire 4.x

## What's Included

**Theme & Layout**
- 7 built-in presets (`Next.js Minimal`, `Awrel Amber`, `Midnight Indigo`, `Emerald Glass`, `Rose Quartz`, `Oceanic Cyan`, `Monochrome Pro`)
- Floating Theme Studio drawer with live preview and DB persistence
- UI density (`compact`, `comfortable`, `spacious`), topbar styles (`glass`, `solid`, `minimal`), card styles (`elevated`, `bordered`, `glass`), and sidebar active indicator styles
- Custom brand name, logo, favicon, login page layout/background, announcement banner, footer text, and custom CSS editor
- Export / Import theme JSON and Reset to Defaults

**Admin Utilities**
- **Saved Table Views** — save filter, search, and sort combinations above any Filament table
- **Command Palette (`Ctrl/⌘ + J`)** — search pages, presets, actions, pinned favorites, and recent pages
- **Activity Logs** (`Settings → Activity Logs`) — logs logins, logouts, failed sign-ins, theme updates, and system actions with CSV export and `AwrelActivity::log(...)`
- **Log Viewer** (`Settings → Log Viewer`) — read recent entries from `storage/logs/*.log`, filter by level, search stack traces, download, or clear
- **System Tools** (`Settings → System Tools`) — view PHP/Laravel/disk/memory status and run safe cache commands
- **Table & UI Polish** — sticky table actions, striped rows, row highlight, skeleton loaders, Zen mode (`Alt+Shift+Z`), keyboard shortcuts (`?`), scroll-to-top button, and offline banner

## Installation

### Single Panel

```bash
composer require khoirulaksara/awrel
php artisan awrel:install
```

Target a specific panel provider:

```bash
php artisan awrel:install --panel=App
```

This runs the migrations (`awrel_settings`, `awrel_activity_logs`, `awrel_table_views`), links `public/storage`, registers `AwrelThemeServiceProvider`, adds `AwrelPlugin::make()` to your panel provider, and publishes Filament assets.

Run diagnostics anytime:

```bash
php artisan awrel:doctor
```

### Multi-Panel Setup

Awrel registers its assets, render hooks, and table configuration per panel inside `AwrelPlugin::boot(Panel $panel)` and scopes CSS under `html[data-awrel-theme]`. Panels without `AwrelPlugin::make()` are unaffected.

```php
// AdminPanelProvider.php
$panel->plugin(
    AwrelPlugin::make()
        ->preset('midnight-indigo')
);

// AppPanelProvider.php
$panel->plugin(
    AwrelPlugin::make()
        ->themeOnly()
        ->preset('nextjs-minimal')
);
```

### Theme Switchers (e.g. Nitpick)

Use `->themeOnly()` when integrating Awrel inside a theme picker so it only applies scoped styling without adding pages, drawers, or layout overrides:

```php
AwrelPlugin::make()
    ->themeOnly()
    ->colors(false)
    ->font(false)
    ->layoutOverrides(false)
```

Awrel is also safe when listed under `extra.laravel.dont-discover` in `composer.json`.

## Plugin Options

```php
use Khoirulaksara\Awrel\AwrelPlugin;

$panel->plugin(
    AwrelPlugin::make()
        ->preset('nextjs-minimal')
        ->colors('#6366f1')            // Hex, Filament color array, or false
        ->font('Inter')                // Font name or false to keep panel font
        ->darkMode(true)               // Optional override; defaults to panel setting
        ->layoutOverrides(true)        // Full-width, boxed, and sidebar width overrides
        ->stickyTableActions()
        ->savedTableViews()
        ->commandPalette()
        ->floatingCustomizer()
        ->pinnedFavorites()
        ->settingsPage(true)
        ->activityLogPage(true)
        ->systemToolsPage(true)
        ->logViewerPage(true)
);
```

## Logging Custom Events

```php
use Khoirulaksara\Awrel\Helpers\AwrelActivity;

AwrelActivity::log('order.refunded', 'Refunded order #1024', [
    'amount' => 150000,
]);
```

## Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Ctrl / ⌘ + J` | Open Command Palette |
| `?` | Open Keyboard Shortcuts |
| `Alt + Shift + Z` | Toggle Zen Mode |
| `Alt + Shift + D` | Toggle Dark / Light Mode |
| `Ctrl / ⌘ + S` | Save form |

## Publishing & Uninstalling

```bash
php artisan vendor:publish --tag=awrel-config
php artisan vendor:publish --tag=awrel-migrations
php artisan vendor:publish --tag=awrel-views
php artisan vendor:publish --tag=awrel-public
```

To remove Awrel and revert all auto-wired changes:

```bash
php artisan awrel:uninstall
```
