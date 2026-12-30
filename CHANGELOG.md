# Changelog

All notable changes to `khoirulaksara/awrel` are documented in this file.

## [1.7.0] - 2026-12-30

### Changed
- Moved web asset registration from `AwrelThemeServiceProvider::packageBooted()` to `AwrelPlugin::boot(Panel $panel)` so panels without Awrel load no Awrel CSS or JS. Console registration remains active for `php artisan filament:assets`.
- Scoped all `FilamentView::registerRenderHook()` callbacks and `Table::configureUsing()` to the active panel ID.
- Scoped CSS variables, surfaces, scrollbars, focus rings, input wrappers, and NProgress rules under `html[data-awrel-theme]`, and layout overrides under `html[data-awrel-theme][data-awrel-layout-overrides]`.
- Added an early exit guard in `resources/js/index.js` when `data-awrel-theme` is not present.
- Changed `AwrelPlugin::make()` to return a new instance per call for independent multi-panel configs.
- Disabled `spa_mode` by default so Filament panels keep standard navigation unless opted in.

### Added
- `AwrelPlugin::themeOnly()` for theme switchers (such as Nitpick) and minimal panels.
- Fluent methods: `colors()`, `font()`, `darkMode()`, `layoutOverrides()`, and `scripts()`.
- Site & SEO settings tab (tagline, meta description, support email, contact phone) for CMS-ready panel setups.
- `audit_auth_events` config toggle to opt out of auth event listeners.
- `filemtime` cache-busting (`?v=`) for uploaded logo, favicon, and login background URLs.
- PHPUnit isolation tests (`tests/PanelIsolationTest.php`).

### Fixed
- Centered `<dialog>` modals (`.awrel-cmd-dialog`, `.awrel-shortcuts-dialog`) under Tailwind v4 Preflight.
- Fixed Livewire array-wrapped `event.detail` handling in live preview listeners.
- Preserved active settings tab after saving in `ThemeSettingsPage`.
- Fixed `SystemToolsPage` Livewire crash when clearing caches (`optimize:clear` / `view:clear`).
- Fixed monochrome white topbar logo toggle in dark mode.
- Fixed animated branded favicon spinner in Livewire SPA mode so it rotates smoothly and restores cleanly.

### Breaking Changes
- None for panels calling `->plugin(AwrelPlugin::make())`.
- Panels that previously received Awrel CSS without registering `AwrelPlugin::make()` must now register it explicitly.

## [1.6.0] - 2026-12-16

### Added
- Saved Table Views (`awrel_table_views` table and API) on Filament tables.
- Log Viewer (`Settings → Log Viewer`) with tail reading, level filter, search, download, and clear.
- Activity Logs (`Settings → Activity Logs`) with auth listeners, CSV export, 30-day pruning, and `AwrelActivity::log()`.
- System Tools (`Settings → System Tools`) for environment metrics and cache commands.
- Floating Theme Studio drawer with DB auto-save and two-way sync with `ThemeSettingsPage`.
- Command Palette (`Ctrl/⌘ + J`) with navigation, presets, pinned favorites, and recent pages.
- 7 theme presets, density/topbar/card/sidebar active styles, announcement banner, environment badge, custom footer, custom CSS editor, and `php artisan awrel:doctor`.

### Fixed
- Updated Laravel constraint to `^11.28|^12.0|^13.0` and fixed PHP 8.2/8.3 syntax compatibility.
- Fixed `ThemeSettings` cache invalidation on writes.
- Fixed double border on Filament v5 `.fi-input-wrp` input groups.
- Fixed sticky table actions via `Table::configureUsing()` and `HEAD_END` CSS injection.
- Made topbar monochrome logo masking opt-in so custom logo colors stay intact by default.

## [1.5.5] - 2026-07-01

### Fixed
- Removed hardcoded version from `composer.json`.
- Loaded package migrations from `database/migrations`.
- Improved skeleton loaders and sticky table actions across Livewire navigation.
