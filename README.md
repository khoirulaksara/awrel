<p align="center">
    <img src="assets/logo-awrel.svg" alt="Awrel Logo" width="150" height="auto">
</p>

# Awrel Theme

![Awrel Theme Banner](assets/awrel-banner.png)

**Premium dashboard theme plugin for Filament v5** — curated one-click presets, real-time live preview, Zen focus mode, keyboard shortcuts overlay, UI density & surface styles, skeleton loaders, glassmorphism, sticky table actions, and more.

## Features

- **Saved Table Views (Filter Sets)** — Save and switch named filter/search/sort presets on every Filament table automatically, persisted per-user in `awrel_table_views`.
- **Laravel Log Viewer (`Settings → Log Viewer`)** — Safely inspect recent `storage/logs/*.log` entries with level filtering, live search, expandable stack traces, download, and clear actions.
- **Pinned Favorites & Recent Pages** — Star any page in the topbar and jump to Favorites or Recently Visited Pages directly inside Command Palette (`Ctrl/⌘ + J`).
- **Activity & Audit Logs (`Settings → Activity Logs`)** — Automatically logs user logins, logouts, failed sign-in attempts, theme updates, and system maintenance actions with CSV export, filtering, 30-day pruning, and `AwrelActivity::log(...)` helper.
- **System Health & Cache Tools (`Settings → System Tools`)** — Live PHP/Laravel/disk/memory diagnostics, 1-click safe cache/optimize Artisan actions, and storage symlink checker.
- **Diagnostic CLI (`php artisan awrel:doctor`)** — Verifies PHP/Laravel compatibility, database tables, service provider wiring, storage symlink, and published Filament assets.
- **Floating Live Theme Studio Drawer** — Slide-over theme customizer accessible on every page (auto-saves to DB with two-way sync to Theme Settings).
- **Quick Command Palette (`Ctrl/⌘ + J`)** — Raycast/Linear-style fuzzy command launcher indexing all panel pages, presets, and quick actions with full keyboard navigation.
- **Ambient Mesh Gradient Aura & Sleek Custom Scrollbars** — Subtle primary-tinted radial workspace aura and thin theme-aware scrollbars.
- **Topbar Quick Controls** — 1-click Dark/Light mode toggle, Zen Focus Mode button, and Command Palette trigger right in the topbar.
- **One-Click Theme Presets** — Switch between 7 curated palettes (`Next.js Minimal`, `Awrel Amber`, `Midnight Indigo`, `Emerald Glass`, `Rose Quartz`, `Oceanic Cyan`, `Monochrome Pro`) in one click.
- **SPA Navigation & Native Livewire Progress Bar** — Fast SPA menu switching styled with your theme's primary color and zero JS progress-bar overhead.
- **Topbar Announcement Banner** — System-wide dismissible notice banner configurable from Theme Settings (with color variants and session persistence).
- **Environment Badge** — Auto-displays a `LOCAL` / `STAGING` / `TESTING` pill in the topbar when not in production.
- **Custom Footer & Custom CSS Editor** — Add copyright footer text (`{year}` supported) and inject custom CSS directly from **Settings → Advanced** without running Vite.
- **Table Enhancements** — Native `Table::configureUsing()` Sticky Table Actions, optional Striped Table Rows, Row Hover Glow, and Click-to-Copy floating `"Copied!"` pill.
- **Instant Live Preview** — Preview Primary Color, Font Family, Border Radius, UI Density, Topbar Style, Card Style, and Sidebar Width in real time before saving.
- **Export / Import & Reset** — Export your theme configuration to JSON, import across environments, or reset to defaults with one click.
- **UI Density Modes** — Switch between `compact`, `comfortable`, and `spacious` spacing.
- **Topbar & Card Surface Styles** — Choose `glass`, `solid`, or `minimal` topbars and `elevated`, `bordered`, or `glass` cards.
- **Zen Focus Mode (`Alt+Shift+Z`)** — Hide sidebar & topbar for a distraction-free workspace with a floating exit pill.
- **Keyboard Shortcuts Overlay (`?`)** — Native glassmorphic shortcuts guide + quick Dark/Light mode toggle (`Alt+Shift+D`).
- **Scroll-to-Top Progress Ring** — Floating scroll-to-top button with a live circular SVG reading-progress indicator.
- **Offline / Reconnected Banner** — Clear status notifications when connection drops and recovers.
- **Toast Countdown Bar** — Animated progress bar inside Filament toast notifications.
- **Skeleton Loaders** — Automatic table, stats overview, and image skeleton placeholders.
- **Sticky Table Actions** — Pin the actions column on horizontal table scroll with safe drag-to-scroll (opt-in).
- **Loading Bar & Animated Favicon Spinner** — Livewire SPA progress bar and canvas-rendered tab spinner.
- **Button Submit Loading & Disabled Button Shake** — Tactile button micro-interactions respecting `prefers-reduced-motion`.
- **Unsaved Changes Guard** — Protects form pages from accidental navigation without flagging search/filter inputs.
- **Custom Branding & Login Page** — Custom logo, centered/split login layouts, background colors & images.
- **Full-Width / Boxed / Horizontal / Right-Sidebar Layouts** — Flexible layout variants with full dark mode support.

## Requirements

- PHP 8.2+
- Laravel 11.28+, 12.x, or 13.x
- Filament 5.x
- Livewire 4.x

## Installation

### 1. Require the package via Composer

```bash
composer require khoirulaksara/awrel
```

### 2. Run the install command

```bash
php artisan awrel:install
```

You can also target a specific panel provider:

```bash
php artisan awrel:install --panel=App
```

This single command will:
- Publish public assets
- Run the database migration and seed default settings
- Register `AwrelThemeServiceProvider` in `bootstrap/providers.php`
- Wire `AwrelPlugin::make()` into your Filament PanelProvider
- Sync Filament assets (`php artisan filament:assets`)

### 3. Customize

Navigate to **Settings → Awrel Theme Settings** in your Filament admin panel to apply presets, preview appearance changes live, or export/import JSON configurations.

## Plugin Configuration

All features default to your database/config settings and can optionally be overridden fluently in your PanelProvider:

```php
use Khoirulaksara\Awrel\AwrelPlugin;

$panel->plugin(
    AwrelPlugin::make()
        ->preset('midnight-indigo')   // Optional default preset override
        ->faviconSpinner()            // Animated favicon spinner
        ->stickyTableActions()        // Sticky table actions + drag-scroll
        ->zenMode()                   // Alt+Shift+Z distraction-free mode
        ->keyboardShortcuts()         // Press ? for shortcuts overlay
        ->scrollToTop()               // Floating scroll-to-top progress ring
        ->offlineBanner()             // Offline / Back online banner
        ->toastCountdown()            // Toast notification countdown bar
        ->settingsPage(true)          // Enable/disable Theme Settings page
);
```

## Environment Variables

| Variable | Default | Description |
|----------|---------|-------------|
| `AWREL_PRIMARY_COLOR` | `#f59e0b` | Default primary accent color |
| `AWREL_FONT_FAMILY` | `Plus Jakarta Sans` | Default font family |
| `AWREL_BORDER_RADIUS` | `2xl` | `sm`, `md`, `lg`, `xl`, or `2xl` |
| `AWREL_DENSITY` | `comfortable` | `compact`, `comfortable`, or `spacious` |
| `AWREL_TOPBAR_STYLE` | `glass` | `glass`, `solid`, or `minimal` |
| `AWREL_CARD_STYLE` | `elevated` | `elevated`, `bordered`, or `glass` |
| `AWREL_SIDEBAR_WIDTH` | `256` | Sidebar width in pixels (`180`–`400`) |
| `AWREL_FAVICON_SPINNER` | `false` | Enable animated favicon spinner |
| `AWREL_STICKY_TABLE_ACTIONS` | `false` | Enable sticky table actions column |
| `AWREL_ZEN_MODE` | `true` | Enable Zen Focus Mode (`Alt+Shift+Z`) |
| `AWREL_KEYBOARD_SHORTCUTS` | `true` | Enable Keyboard Shortcuts overlay (`?`) |
| `AWREL_SCROLL_TO_TOP` | `true` | Enable scroll-to-top progress button |
| `AWREL_OFFLINE_BANNER` | `true` | Enable offline/reconnected banner |
| `AWREL_TOAST_COUNTDOWN` | `true` | Enable toast countdown progress bar |

## Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `?` | Open Keyboard Shortcuts overlay |
| `Alt + Shift + Z` | Toggle Zen Focus Mode |
| `Alt + Shift + D` | Toggle Dark / Light Mode |
| `Ctrl / Cmd + S` | Save current form |
| `Esc` | Exit Zen Mode / close dialog |

## Publishing Assets

```bash
php artisan vendor:publish --tag=awrel-config
php artisan vendor:publish --tag=awrel-migrations
php artisan vendor:publish --tag=awrel-views
php artisan vendor:publish --tag=awrel-public
```

## Uninstalling

```bash
php artisan awrel:uninstall
```
