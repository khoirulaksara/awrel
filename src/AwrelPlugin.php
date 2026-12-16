<?php

namespace Khoirulaksara\Awrel;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\Tables\Table;
use Khoirulaksara\Awrel\Filament\Pages\ActivityLogPage;
use Khoirulaksara\Awrel\Filament\Pages\LogViewerPage;
use Khoirulaksara\Awrel\Filament\Pages\SystemToolsPage;
use Khoirulaksara\Awrel\Filament\Pages\ThemeSettingsPage;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Services\HookRegistrar;

class AwrelPlugin implements Plugin
{
    /**
     * When null, the DB/config settings control the feature.
     * Set to true/false via fluent method to override DB settings.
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

    protected bool $settingsPageEnabled = true;

    protected bool $activityLogPageEnabled = true;

    protected bool $systemToolsPageEnabled = true;

    protected bool $logViewerPageEnabled = true;

    protected ?string $defaultPreset = null;

    public function getId(): string
    {
        return 'awrel-theme';
    }

    public static function make(): static
    {
        return app(static::class);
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

    public function spaMode(bool $condition = true, bool $prefetch = true): static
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

        try {
            $primaryColor = ThemeSettings::primaryColor();
            if ($primaryColor !== '') {
                $panel->colors([
                    'primary' => Color::hex($primaryColor),
                ]);
            }

            $panel->sidebarWidth(ThemeSettings::sidebarWidth().'px');

            if (ThemeSettings::isHorizontalNavigation()) {
                $panel->topNavigation(true);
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
        (new HookRegistrar($this))->registerHooks();

        Table::configureUsing(function (Table $table): void {
            if ($this->isStickyTableActionsEnabled()) {
                $table->extraAttributes(['data-awrel-sticky-table' => 'true'], merge: true);
            }
        });
    }
}
