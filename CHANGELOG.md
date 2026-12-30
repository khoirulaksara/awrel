# Changelog

All notable changes to `khoirulaksara/awrel` are documented in this file.

## [1.8.0] - 2026-12-30

### Added
- **Dashboard Widget Pack**: `AwrelWelcomeWidget`, `AwrelQuickLinksWidget`, and `AwrelRecentActivityWidget` registered automatically via `AwrelPlugin::dashboardWidgets()` (opt-outable per panel and disabled in `themeOnly()`).
- **Hide Default Filament Widgets**: `AwrelPlugin::hideDefaultWidgets()` and `hide_default_widgets` setting to cleanly hide Filament's default `AccountWidget` and `FilamentInfoWidget`.
- **Auth & Login Page Builder**: 4 layouts (`centered`, `glass`, `split`, `minimal`), 4 backdrop gradients (`mesh`, `aurora`, `midnight`, `sunset`), custom headline/subtitle, and support link footer.
- **Per-User Preferences**: `awrel_user_preferences` table, `UserPreferences` helper, `/awrel/user-preferences` endpoints, and a `Workspace / My Preferences` save scope toggle in Theme Studio.
- **Multi-Tenant Theme Scoping**: nullable `tenant_id` column on `awrel_settings` with automatic `Filament::getTenant()` scoping and isolated per-tenant caching.
- **Custom Profile Page**: `AwrelProfilePage` registered via `AwrelPlugin::profilePage()` with Account (avatar, job title, phone, bio), Security (password change + recent account activity), and My Workspace segmented preference tabs, plus `AwrelAvatarProvider` so uploaded avatars appear in the topbar user menu automatically.
- **Filament Shield Integration**: `ShieldBridge` & `AwrelPlugin::withShield()` auto-register `FilamentShieldPlugin` when `bezhansalleh/filament-shield` is installed, display user roles on the profile page, add a `Sync Shield Permissions` button in System Tools, and enforce Shield permissions across Awrel pages and widgets.
- **Built-in Phosphor Duotone Icons**: zero-dependency `PhosphorIcons` icon set (`AwrelPlugin::phosphorIcons()`) replacing Filament v5 panel, table, action, modal, breadcrumb, and pagination icon aliases.
- **Sharp Corner Mode (`none` / `0px`)**: added `none` (`0px`) as the default corner radius with universal sharp-corner enforcement across Filament and Awrel components.
- **GitHub Actions CI**: `.github/workflows/tests.yml` testing PHP 8.2, 8.3, and 8.4 with `php -l` and PHPUnit, plus `tests/FeaturePackTest.php`.

### Fixed
- Fixed light-mode dropdown text/icon contrast inside colored (`glass` / `solid`) topbars.
- Fixed sibling `glass` `.fi-section` stacking context overlapping open `ColorPicker` and `Select` popovers.
- Reorganized `ThemeSettingsPage` and `AwrelProfilePage` into compact sections with segmented `ToggleButtons`.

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
