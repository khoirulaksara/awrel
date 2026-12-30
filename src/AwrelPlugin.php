<?php

namespace Khoirulaksara\Awrel;

use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentAsset;
use Filament\Tables\Table;
use Khoirulaksara\Awrel\Filament\Pages\ActivityLogPage;
use Khoirulaksara\Awrel\Filament\Pages\AwrelProfilePage;
use Khoirulaksara\Awrel\Filament\Pages\LogViewerPage;
use Khoirulaksara\Awrel\Filament\Pages\SystemToolsPage;
use Khoirulaksara\Awrel\Filament\Pages\ThemeSettingsPage;
use Khoirulaksara\Awrel\Filament\Widgets\AwrelQuickLinksWidget;
use Khoirulaksara\Awrel\Filament\Widgets\AwrelRecentActivityWidget;
use Khoirulaksara\Awrel\Filament\Widgets\AwrelWelcomeWidget;
use Khoirulaksara\Awrel\Helpers\ShieldBridge;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Services\AwrelAvatarProvider;
use Khoirulaksara\Awrel\Services\HookRegistrar;
use Khoirulaksara\Awrel\Services\PhosphorIcons;

class AwrelPlugin implements Plugin
{
    /**
     * When null, the DB/config settings control the feature.
     * Set to true/false via fluent method to override DB settings per panel instance.
     */
    protected ?bool $faviconSpinnerEnabled = null;

    protected ?bool $stickyTableActionsEnabled = null;

    protected ?bool $loadingBarEnabled = null;

    protected ?bool $spaModeEnabled = null;

    protected ?bool $spaPrefetchEnabled = null;

    protected ?bool $pageTransitionEnabled = null;

    protected ?bool $buttonSubmitLoadingEnabled = null;

    protected ?bool $unsavedChangesGuardEnabled = null;

    protected ?bool $zenModeEnabled = null;

    protected ?bool $keyboardShortcutsEnabled = null;

    protected ?bool $quickThemeSwitcherEnabled = null;

    protected ?bool $scrollToTopEnabled = null;

    protected ?bool $offlineBannerEnabled = null;

    protected ?bool $toastCountdownEnabled = null;

    protected ?bool $environmentBadgeEnabled = null;

    protected ?bool $tableStripedRowsEnabled = null;

    protected ?bool $tableHoverHighlightEnabled = null;

    protected ?bool $clickToCopyFeedbackEnabled = null;

    protected ?bool $floatingCustomizerEnabled = null;

    protected ?bool $commandPaletteEnabled = null;

    protected ?bool $ambientGradientEnabled = null;

    protected ?bool $savedTableViewsEnabled = null;

    protected ?bool $pinnedFavoritesEnabled = null;

    protected ?bool $perUserPreferencesEnabled = null;

    protected ?bool $dashboardWidgetsEnabled = null;

    protected ?bool $hideDefaultWidgetsEnabled = null;

    protected ?bool $profilePageEnabled = null;

    protected ?bool $shieldEnabled = null;

    protected ?bool $phosphorIconsEnabled = null;

    protected bool $settingsPageEnabled = true;

    protected bool $activityLogPageEnabled = true;

    protected bool $systemToolsPageEnabled = true;

    protected bool $logViewerPageEnabled = true;

    protected bool $layoutOverridesEnabled = true;

    protected bool $manageColors = true;

    protected bool $manageFont = true;

    protected bool $includeScripts = true;

    protected ?bool $darkModeOverride = null;

    /** @var array<string, mixed>|string|null */
    protected array|string|null $customColors = null;

    protected ?string $customFont = null;

    protected ?string $defaultPreset = null;

    public function getId(): string
    {
        return 'awrel-theme';
    }

    /**
     * Always returns a fresh plugin instance so multi-panel apps and dynamic
     * theme switchers (e.g. Nitpick) can configure each panel independently.
     */
    public static function make(): static
    {
        return new static();
    }

    /**
     * Clean theme-only mode ideal for theme switchers (e.g. Nitpick) or secondary panels:
     * applies scoped Awrel styling without extra pages, floating widgets, or layout hijacking.
     */
    public function themeOnly(bool $condition = true): static
    {
        if ($condition) {
            $this->settingsPageEnabled = false;
            $this->activityLogPageEnabled = false;
            $this->systemToolsPageEnabled = false;
            $this->logViewerPageEnabled = false;
            $this->floatingCustomizerEnabled = false;
            $this->commandPaletteEnabled = false;
            $this->savedTableViewsEnabled = false;
            $this->pinnedFavoritesEnabled = false;
            $this->environmentBadgeEnabled = false;
            $this->zenModeEnabled = false;
            $this->quickThemeSwitcherEnabled = false;
            $this->spaModeEnabled = false;
            $this->layoutOverridesEnabled = false;
            $this->perUserPreferencesEnabled = false;
            $this->dashboardWidgetsEnabled = false;
            $this->hideDefaultWidgetsEnabled = false;
            $this->profilePageEnabled = false;
            $this->shieldEnabled = false;
        }

        return $this;
    }

    /**
     * Configure a custom primary color hex or Filament color array for this panel instance.
     * Pass false to let the panel or theme switcher manage colors exclusively.
     *
     * @param  array<string, mixed>|string|bool  $colors
     */
    public function colors(array|string|bool $colors): static
    {
        if ($colors === false) {
            $this->manageColors = false;
            $this->customColors = null;

            return $this;
        }

        $this->manageColors = true;
        $this->customColors = is_bool($colors) ? null : $colors;

        return $this;
    }

    public function shouldManageColors(): bool
    {
        return $this->manageColors;
    }

    /**
     * Configure a custom font family for this panel instance.
     * Pass false to let the panel or theme switcher manage typography exclusively.
     */
    public function font(string|bool|null $font): static
    {
        if ($font === false) {
            $this->manageFont = false;
            $this->customFont = null;

            return $this;
        }

        $this->manageFont = true;
        $this->customFont = is_string($font) ? $font : null;

        return $this;
    }

    public function shouldManageFont(): bool
    {
        return $this->manageFont;
    }

    public function resolvedFont(): string
    {
        return $this->customFont ?? ThemeSettings::fontFamily();
    }

    /**
     * Control whether Awrel overrides panel layout (full-width, boxed, sidebar width/position).
     * Disable for strict multi-theme compatibility.
     */
    public function layoutOverrides(bool $condition = true): static
    {
        $this->layoutOverridesEnabled = $condition;

        return $this;
    }

    public function hasLayoutOverrides(): bool
    {
        return $this->layoutOverridesEnabled;
    }

    /**
     * Respect or override dark mode support on this panel.
     * When null (default), Awrel honors the panel's own darkMode() configuration.
     */
    public function darkMode(?bool $condition = true): static
    {
        $this->darkModeOverride = $condition;

        return $this;
    }

    public function scripts(bool $condition = true): static
    {
        $this->includeScripts = $condition;

        return $this;
    }

    public function settingsPage(bool $condition = true): static
    {
        $this->settingsPageEnabled = $condition;

        return $this;
    }

    public function activityLogPage(bool $condition = true): static
    {
        $this->activityLogPageEnabled = $condition;

        return $this;
    }

    public function systemToolsPage(bool $condition = true): static
    {
        $this->systemToolsPageEnabled = $condition;

        return $this;
    }

    public function logViewerPage(bool $condition = true): static
    {
        $this->logViewerPageEnabled = $condition;

        return $this;
    }

    public function preset(?string $presetKey): static
    {
        $this->defaultPreset = $presetKey;

        return $this;
    }

    public function faviconSpinner(bool $condition = true): static
    {
        $this->faviconSpinnerEnabled = $condition;

        return $this;
    }

    public function isFaviconSpinnerEnabled(): bool
    {
        return $this->faviconSpinnerEnabled ?? ThemeSettings::isFaviconSpinnerEnabled();
    }

    public function stickyTableActions(bool $condition = true): static
    {
        $this->stickyTableActionsEnabled = $condition;

        return $this;
    }

    public function isStickyTableActionsEnabled(): bool
    {
        return $this->stickyTableActionsEnabled ?? ThemeSettings::isStickyTableActionsEnabled();
    }

    public function loadingBar(bool $condition = true): static
    {
        $this->loadingBarEnabled = $condition;

        return $this;
    }

    public function isLoadingBarEnabled(): bool
    {
        return $this->loadingBarEnabled ?? ThemeSettings::isLoadingBarEnabled();
    }

    public function spaMode(bool $condition = true, bool $prefetch = false): static
    {
        $this->spaModeEnabled = $condition;
        $this->spaPrefetchEnabled = $prefetch;

        return $this;
    }

    public function isSpaModeEnabled(): bool
    {
        return $this->spaModeEnabled ?? ThemeSettings::isSpaModeEnabled();
    }

    public function isSpaPrefetchEnabled(): bool
    {
        return $this->spaPrefetchEnabled ?? ThemeSettings::isSpaPrefetchEnabled();
    }

    public function pageTransition(bool $condition = true): static
    {
        $this->pageTransitionEnabled = $condition;

        return $this;
    }

    public function isPageTransitionEnabled(): bool
    {
        return $this->pageTransitionEnabled ?? ThemeSettings::isPageTransitionEnabled();
    }

    public function buttonSubmitLoading(bool $condition = true): static
    {
        $this->buttonSubmitLoadingEnabled = $condition;

        return $this;
    }

    public function isButtonSubmitLoadingEnabled(): bool
    {
        return $this->buttonSubmitLoadingEnabled ?? ThemeSettings::isButtonSubmitLoadingEnabled();
    }

    public function unsavedChangesGuard(bool $condition = true): static
    {
        $this->unsavedChangesGuardEnabled = $condition;

        return $this;
    }

    public function isUnsavedChangesGuardEnabled(): bool
    {
        return $this->unsavedChangesGuardEnabled ?? ThemeSettings::isUnsavedChangesGuardEnabled();
    }

    public function zenMode(bool $condition = true): static
    {
        $this->zenModeEnabled = $condition;

        return $this;
    }

    public function isZenModeEnabled(): bool
    {
        return $this->zenModeEnabled ?? ThemeSettings::isZenModeEnabled();
    }

    public function keyboardShortcuts(bool $condition = true): static
    {
        $this->keyboardShortcutsEnabled = $condition;

        return $this;
    }

    public function isKeyboardShortcutsEnabled(): bool
    {
        return $this->keyboardShortcutsEnabled ?? ThemeSettings::isKeyboardShortcutsEnabled();
    }

    public function quickThemeSwitcher(bool $condition = true): static
    {
        $this->quickThemeSwitcherEnabled = $condition;

        return $this;
    }

    public function isQuickThemeSwitcherEnabled(): bool
    {
        return $this->quickThemeSwitcherEnabled ?? ThemeSettings::isQuickThemeSwitcherEnabled();
    }

    public function scrollToTop(bool $condition = true): static
    {
        $this->scrollToTopEnabled = $condition;

        return $this;
    }

    public function isScrollToTopEnabled(): bool
    {
        return $this->scrollToTopEnabled ?? ThemeSettings::isScrollToTopEnabled();
    }

    public function offlineBanner(bool $condition = true): static
    {
        $this->offlineBannerEnabled = $condition;

        return $this;
    }

    public function isOfflineBannerEnabled(): bool
    {
        return $this->offlineBannerEnabled ?? ThemeSettings::isOfflineBannerEnabled();
    }

    public function toastCountdown(bool $condition = true): static
    {
        $this->toastCountdownEnabled = $condition;

        return $this;
    }

    public function isToastCountdownEnabled(): bool
    {
        return $this->toastCountdownEnabled ?? ThemeSettings::isToastCountdownEnabled();
    }

    public function environmentBadge(bool $condition = true): static
    {
        $this->environmentBadgeEnabled = $condition;

        return $this;
    }

    public function isEnvironmentBadgeEnabled(): bool
    {
        return $this->environmentBadgeEnabled ?? ThemeSettings::isEnvironmentBadgeEnabled();
    }

    public function tableStripedRows(bool $condition = true): static
    {
        $this->tableStripedRowsEnabled = $condition;

        return $this;
    }

    public function isTableStripedRowsEnabled(): bool
    {
        return $this->tableStripedRowsEnabled ?? ThemeSettings::isTableStripedRowsEnabled();
    }

    public function tableHoverHighlight(bool $condition = true): static
    {
        $this->tableHoverHighlightEnabled = $condition;

        return $this;
    }

    public function isTableHoverHighlightEnabled(): bool
    {
        return $this->tableHoverHighlightEnabled ?? ThemeSettings::isTableHoverHighlightEnabled();
    }

    public function clickToCopyFeedback(bool $condition = true): static
    {
        $this->clickToCopyFeedbackEnabled = $condition;

        return $this;
    }

    public function isClickToCopyFeedbackEnabled(): bool
    {
        return $this->clickToCopyFeedbackEnabled ?? ThemeSettings::isClickToCopyFeedbackEnabled();
    }

    public function floatingCustomizer(bool $condition = true): static
    {
        $this->floatingCustomizerEnabled = $condition;

        return $this;
    }

    public function isFloatingCustomizerEnabled(): bool
    {
        return $this->floatingCustomizerEnabled ?? ThemeSettings::isFloatingCustomizerEnabled();
    }

    public function commandPalette(bool $condition = true): static
    {
        $this->commandPaletteEnabled = $condition;

        return $this;
    }

    public function isCommandPaletteEnabled(): bool
    {
        return $this->commandPaletteEnabled ?? ThemeSettings::isCommandPaletteEnabled();
    }

    public function ambientGradient(bool $condition = true): static
    {
        $this->ambientGradientEnabled = $condition;

        return $this;
    }

    public function isAmbientGradientEnabled(): bool
    {
        return $this->ambientGradientEnabled ?? ThemeSettings::isAmbientGradientEnabled();
    }

    public function savedTableViews(bool $condition = true): static
    {
        $this->savedTableViewsEnabled = $condition;

        return $this;
    }

    public function isSavedTableViewsEnabled(): bool
    {
        return $this->savedTableViewsEnabled ?? ThemeSettings::isSavedTableViewsEnabled();
    }

    public function pinnedFavorites(bool $condition = true): static
    {
        $this->pinnedFavoritesEnabled = $condition;

        return $this;
    }

    public function isPinnedFavoritesEnabled(): bool
    {
        return $this->pinnedFavoritesEnabled ?? ThemeSettings::isPinnedFavoritesEnabled();
    }

    public function perUserPreferences(bool $condition = true): static
    {
        $this->perUserPreferencesEnabled = $condition;

        return $this;
    }

    public function isPerUserPreferencesEnabled(): bool
    {
        return $this->perUserPreferencesEnabled ?? ThemeSettings::isPerUserPreferencesEnabled();
    }

    public function dashboardWidgets(bool $condition = true): static
    {
        $this->dashboardWidgetsEnabled = $condition;

        return $this;
    }

    public function isDashboardWidgetsEnabled(): bool
    {
        return $this->dashboardWidgetsEnabled ?? ThemeSettings::isDashboardWidgetsEnabled();
    }

    public function hideDefaultWidgets(bool $condition = true): static
    {
        $this->hideDefaultWidgetsEnabled = $condition;

        return $this;
    }

    public function isHideDefaultWidgetsEnabled(): bool
    {
        return $this->hideDefaultWidgetsEnabled ?? ThemeSettings::isHideDefaultWidgetsEnabled();
    }

    public function profilePage(bool $condition = true): static
    {
        $this->profilePageEnabled = $condition;

        return $this;
    }

    public function isProfilePageEnabled(): bool
    {
        return $this->profilePageEnabled ?? ThemeSettings::isCustomProfilePageEnabled();
    }

    public function withShield(bool $condition = true): static
    {
        $this->shieldEnabled = $condition;

        return $this;
    }

    public function isShieldEnabled(): bool
    {
        return $this->shieldEnabled ?? ThemeSettings::isShieldIntegrationEnabled();
    }

    public function phosphorIcons(bool $condition = true): static
    {
        $this->phosphorIconsEnabled = $condition;

        return $this;
    }

    public function isPhosphorIconsEnabled(): bool
    {
        return $this->phosphorIconsEnabled ?? ThemeSettings::isPhosphorIconsEnabled();
    }

    /**
     * @return list<class-string>
     */
    public function getWidgets(): array
    {
        if (! $this->isDashboardWidgetsEnabled()) {
            return [];
        }

        return [
            AwrelWelcomeWidget::class,
            AwrelQuickLinksWidget::class,
            AwrelRecentActivityWidget::class,
        ];
    }

    /**
     * @return list<class-string>
     */
    public function getPages(): array
    {
        $pages = [];

        if ($this->settingsPageEnabled) {
            $pages[] = ThemeSettingsPage::class;
        }

        if ($this->activityLogPageEnabled) {
            $pages[] = ActivityLogPage::class;
        }

        if ($this->systemToolsPageEnabled) {
            $pages[] = SystemToolsPage::class;
        }

        if ($this->logViewerPageEnabled) {
            $pages[] = LogViewerPage::class;
        }

        return $pages;
    }

    public function resolvedPrimaryColor(): ?string
    {
        if (! $this->manageColors) {
            return null;
        }

        if (is_string($this->customColors) && $this->customColors !== '') {
            return $this->customColors;
        }

        return ThemeSettings::primaryColor();
    }

    public function register(Panel $panel): void
    {
        if ($this->defaultPreset !== null) {
            $preset = ThemeSettings::presets()[$this->defaultPreset] ?? null;
            if (is_array($preset)) {
                ThemeSettings::setOverride($preset);
            }
        }

        if ($this->getPages() !== []) {
            $panel->pages($this->getPages());
        }

        if ($this->getWidgets() !== []) {
            $panel->widgets($this->getWidgets());
        }

        if ($this->isProfilePageEnabled()) {
            if (! $panel->hasProfile()) {
                $panel->profile(AwrelProfilePage::class, isSimple: false);
            }
            $panel->defaultAvatarProvider(AwrelAvatarProvider::class);
        }

        if ($this->isShieldEnabled()) {
            ShieldBridge::registerOnPanel($panel);
        }

        if ($this->darkModeOverride !== null) {
            $panel->darkMode($this->darkModeOverride);
        }

        try {
            if ($this->manageColors) {
                if (is_array($this->customColors)) {
                    $panel->colors($this->customColors);
                } else {
                    $primaryColor = $this->resolvedPrimaryColor();
                    if ($primaryColor !== null && $primaryColor !== '') {
                        $panel->colors([
                            'primary' => Color::hex($primaryColor),
                        ]);
                    }
                }
            }

            if ($this->layoutOverridesEnabled) {
                $panel->sidebarWidth(ThemeSettings::sidebarWidth().'px');

                if (ThemeSettings::isHorizontalNavigation()) {
                    $panel->topNavigation(true);
                }
            }

            if ($this->isSpaModeEnabled()) {
                $panel->spa(hasPrefetching: $this->isSpaPrefetchEnabled());
            }

            if ($brandName = ThemeSettings::brandName()) {
                $panel->brandName($brandName);
            }

            if ($faviconUrl = ThemeSettings::faviconUrl()) {
                $panel->favicon($faviconUrl);
            }
        } catch (\Throwable) {
            // Database or config may not be ready yet during fresh installation.
        }
    }

    public function boot(Panel $panel): void
    {
        // Panel-scoped asset registration: only loaded when THIS panel boots AwrelPlugin.
        FilamentAsset::register(
            AwrelThemeServiceProvider::assets($this->includeScripts),
            AwrelThemeServiceProvider::assetPackageName(),
        );

        if ($this->isPhosphorIconsEnabled()) {
            PhosphorIcons::register();
        }

        (new HookRegistrar($this, $panel))->registerHooks();

        $panelId = $panel->getId();

        Table::configureUsing(function (Table $table) use ($panelId): void {
            if (Filament::getCurrentPanel()?->getId() !== $panelId) {
                return;
            }

            if ($this->isStickyTableActionsEnabled()) {
                $table->extraAttributes(['data-awrel-sticky-table' => 'true'], merge: true);
            }
        });
    }
}
