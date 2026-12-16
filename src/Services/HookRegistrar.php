<?php

namespace Khoirulaksara\Awrel\Services;

use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Khoirulaksara\Awrel\AwrelPlugin;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;

class HookRegistrar
{
    public function __construct(protected AwrelPlugin $awrelPlugin) {}

    public function registerHooks(): void
    {
        $this->registerDatasetBootScript();
        $this->registerDynamicStyles();
        $this->registerAnnouncementBanner();
        $this->registerEnvironmentBadge();
        $this->registerTopbarQuickControls();
        $this->registerCustomFooter();
    }

    /**
     * Maps opt-in dataset flags (read by resources/js/index.js) to the
     * AwrelPlugin::is*Enabled() method that decides whether the feature is on.
     *
     * @return array<string, string>
     */
    private function featureFlags(): array
    {
        return [
            'awrelFaviconSpinner' => 'isFaviconSpinnerEnabled',
            'awrelLoadingBar' => 'isLoadingBarEnabled',
            'awrelPageTransition' => 'isPageTransitionEnabled',
            'awrelButtonSubmitLoading' => 'isButtonSubmitLoadingEnabled',
            'awrelUnsavedChangesGuard' => 'isUnsavedChangesGuardEnabled',
            'awrelStickyActions' => 'isStickyTableActionsEnabled',
            'awrelZenMode' => 'isZenModeEnabled',
            'awrelKeyboardShortcuts' => 'isKeyboardShortcutsEnabled',
            'awrelScrollToTop' => 'isScrollToTopEnabled',
            'awrelOfflineBanner' => 'isOfflineBannerEnabled',
            'awrelToastCountdown' => 'isToastCountdownEnabled',
            'awrelClickToCopy' => 'isClickToCopyFeedbackEnabled',
            'awrelFloatingCustomizer' => 'isFloatingCustomizerEnabled',
            'awrelCommandPalette' => 'isCommandPaletteEnabled',
            'awrelAmbientGradient' => 'isAmbientGradientEnabled',
            'awrelSavedTableViews' => 'isSavedTableViewsEnabled',
            'awrelPinnedFavorites' => 'isPinnedFavoritesEnabled',
        ];
    }

    /**
     * Inject a single lightweight inline script in <head> that sets all active
     * feature flags and surface mode attributes on <html> before first paint.
     */
    private function registerDatasetBootScript(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_START,
            function (): string {
                $assignments = [];

                foreach ($this->featureFlags() as $dataset => $isEnabledMethod) {
                    if ($this->awrelPlugin->{$isEnabledMethod}()) {
                        $assignments[] = "d.{$dataset}='';";
                    }
                }

                $density = e(ThemeSettings::density());
                $topbarStyle = e(ThemeSettings::topbarStyle());
                $cardStyle = e(ThemeSettings::cardStyle());
                $sidebarActive = e(ThemeSettings::sidebarActiveStyle());
                $radius = e(ThemeSettings::borderRadius());
                $primaryColor = e(ThemeSettings::primaryColor());
                $csrf = e(csrf_token());
                $saveUrl = e(url('/awrel/theme-studio/save'));
                $resetUrl = e(url('/awrel/theme-studio/reset'));
                $tableViewsUrl = e(url('/awrel/table-views'));

                $assignments[] = "d.awrelDensity='{$density}';";
                $assignments[] = "d.awrelTopbarStyle='{$topbarStyle}';";
                $assignments[] = "d.awrelCardStyle='{$cardStyle}';";
                $assignments[] = "d.awrelSidebarActive='{$sidebarActive}';";
                $assignments[] = "d.awrelRadius='{$radius}';";
                $assignments[] = "d.awrelPrimaryColor='{$primaryColor}';";
                $assignments[] = "d.awrelCsrf='{$csrf}';";
                $assignments[] = "d.awrelSaveUrl='{$saveUrl}';";
                $assignments[] = "d.awrelResetUrl='{$resetUrl}';";
                $assignments[] = "d.awrelTableViewsUrl='{$tableViewsUrl}';";

                $body = implode('', $assignments);

                return "<script data-navigate-once>(function(){var d=document.documentElement.dataset;{$body}})();</script>";
            },
        );
    }

    private function registerDynamicStyles(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn (): string => $this->renderHeadStyles(),
        );
    }

    private function renderHeadStyles(): string
    {
        $font = e(ThemeSettings::fontFamily());
        $radiusCss = $this->radiusCssValue(ThemeSettings::borderRadius());
        $sidebarWidth = ThemeSettings::sidebarWidth();

        return $this->fontLink($font)
            .$this->wrapStyle(
                $this->rootVariables($font, $radiusCss, $sidebarWidth)
                .$this->globalFontFace($font)
                .$this->borderRadiusRules()
                .$this->logoCss()
                .$this->loginCss()
                .$this->boxedLayoutCss()
                .$this->sidebarPositionCss()
                .$this->stickyTableActionsCss()
                .$this->tableEnhancementsCss(),
            )
            .$this->customCssTag();
    }

    private function wrapStyle(string $rules): string
    {
        return "<style id=\"awrel-dynamic-styles\">{$rules}</style>";
    }

    private function radiusCssValue(string $radius): string
    {
        return match ($radius) {
            'sm' => '0.375rem',
            'md' => '0.5rem',
            'lg' => '0.75rem',
            'xl' => '1rem',
            '2xl' => '1.25rem',
            default => '1.25rem',
        };
    }

    private function fontLink(string $font): string
    {
        if (
            $font === '' ||
            in_array(strtolower($font), [
                'sans-serif',
                'serif',
                'monospace',
                'system-ui',
            ], true)
        ) {
            return '';
        }

        $fontUrlName = str_replace(' ', '+', $font);

        return <<<HTML

            <link rel="preconnect" href="https://fonts.googleapis.com" data-navigate-once>
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin data-navigate-once>
            <link href="https://fonts.googleapis.com/css2?family={$fontUrlName}:wght@300;400;500;600;700&display=swap" rel="stylesheet" data-navigate-once>
        HTML;
    }

    private function rootVariables(
        string $font,
        string $radiusCss,
        int $sidebarWidth,
    ): string {
        $primaryCss = $this->primaryColorCss();

        return <<<CSS

            :root {
                --awrel-font-family: "{$font}", ui-sans-serif, system-ui, sans-serif;
                --awrel-sidebar-width: {$sidebarWidth}px;
                --awrel-border-radius: {$radiusCss};
        {$primaryCss}
            }
        CSS;
    }

    private function primaryColorCss(): string
    {
        $primaryHex = ThemeSettings::primaryColor();
        $css = '';

        try {
            $shades = Color::hex($primaryHex);
            foreach ($shades as $shade => $colorValue) {
                if (is_array($colorValue) && count($colorValue) === 3) {
                    $rgb = "rgb({$colorValue[0]} {$colorValue[1]} {$colorValue[2]})";
                    $css .= "        --color-primary-{$shade}: {$rgb};\n";
                    $css .= "        --primary-{$shade}: {$rgb};\n";
                } elseif (is_string($colorValue)) {
                    $normalized = preg_match('/^\d+\s+\d+\s+\d+$/', trim($colorValue))
                        ? "rgb({$colorValue})"
                        : $colorValue;
                    $css .= "        --color-primary-{$shade}: {$normalized};\n";
                    $css .= "        --primary-{$shade}: {$normalized};\n";
                }
            }
        } catch (\Throwable) {
            $css = <<<'CSS'
                --color-primary-50: rgb(255 251 235);
                --primary-50: rgb(255 251 235);
                --color-primary-100: rgb(254 243 199);
                --primary-100: rgb(254 243 199);
                --color-primary-200: rgb(253 230 138);
                --primary-200: rgb(253 230 138);
                --color-primary-300: rgb(252 211 77);
                --primary-300: rgb(252 211 77);
                --color-primary-400: rgb(251 191 36);
                --primary-400: rgb(251 191 36);
                --color-primary-500: rgb(245 158 11);
                --primary-500: rgb(245 158 11);
                --color-primary-600: rgb(217 119 6);
                --primary-600: rgb(217 119 6);
                --color-primary-700: rgb(180 83 9);
                --primary-700: rgb(180 83 9);
                --color-primary-800: rgb(146 64 14);
                --primary-800: rgb(146 64 14);
                --color-primary-900: rgb(120 53 15);
                --primary-900: rgb(120 53 15);
                --color-primary-950: rgb(69 26 3);
                --primary-950: rgb(69 26 3);
            CSS;
        }

        return $css;
    }

    private function globalFontFace(string $font): string
    {
        return <<<CSS

            :root, html, body, .fi-body {
                --font-sans: "{$font}", ui-sans-serif, system-ui, sans-serif !important;
                --font-family-sans: "{$font}", ui-sans-serif, system-ui, sans-serif !important;
                font-family: "{$font}", ui-sans-serif, system-ui, sans-serif !important;
            }
        CSS;
    }

    private function borderRadiusRules(): string
    {
        return <<<'CSS'

            .fi-section:not(.fi-section-not-contained),
            .fi-wi-stats-overview-stat,
            .fi-ta-ctn,
            .fi-dropdown-panel,
            .fi-modal-window,
            .fi-section-header,
            .awrel-table-skeleton-header,
            .awrel-skeleton-card {
                border-radius: var(--awrel-border-radius);
            }
            .fi-input-wrp,
            .fi-btn,
            .badge {
                border-radius: min(var(--awrel-border-radius), 0.75rem);
            }
        CSS;
    }

    private function logoCss(): string
    {
        $logoUrl = ThemeSettings::logoUrl();
        if (! $logoUrl) {
            return '';
        }

        $safeLogoUrl = e($logoUrl);

        $monochromeCss = ThemeSettings::isLogoMonochromeTopbar()
            ? <<<CSS

                html:not(.dark)[data-awrel-topbar-style="glass"] .fi-topbar .fi-logo,
                html:not(.dark)[data-awrel-topbar-style="solid"] .fi-topbar .fi-logo {
                    -webkit-mask: url({$safeLogoUrl}) no-repeat center !important;
                    mask: url({$safeLogoUrl}) no-repeat center !important;
                    -webkit-mask-size: contain !important;
                    mask-size: contain !important;
                    background-image: none !important;
                    background: #ffffff !important;
                    background-color: #ffffff !important;
                }
            CSS
            : '';

        return <<<CSS

            .fi-logo {
                background: url({$safeLogoUrl}) no-repeat center !important;
                background-size: contain !important;
                color: transparent !important;
                text-indent: -9999px !important;
                overflow: hidden !important;
                width: 130px !important;
                height: 2rem !important;
            }
            .fi-logo * {
                display: none !important;
                visibility: hidden !important;
            }
            .fi-sidebar-header .fi-logo {
                width: 100% !important;
                max-width: 180px !important;
                height: 2.5rem !important;
            }
            {$monochromeCss}
        CSS;
    }

    private function loginCss(): string
    {
        $loginLayout = ThemeSettings::loginLayout();
        $loginBgColor = ThemeSettings::loginBackgroundColor();
        $loginBgImageUrl = ThemeSettings::loginBackgroundImageUrl();

        if ($loginLayout !== 'split' && ! $loginBgColor && ! $loginBgImageUrl) {
            return '';
        }

        $css = "\n\n/* Custom Login Page */\n";

        if ($loginBgImageUrl) {
            $safeBg = e($loginBgImageUrl);
            $css .= <<<CSS
                .fi-simple-layout {
                    background-image: url({$safeBg}) !important;
                    background-size: cover !important;
                    background-position: center !important;
                }
                .fi-simple-layout .fi-simple-main {
                    background: rgba(255, 255, 255, 0.9) !important;
                    backdrop-filter: blur(12px) !important;
                }
                .dark .fi-simple-layout .fi-simple-main {
                    background: rgba(17, 24, 39, 0.9) !important;
                }
            CSS;
        }

        if ($loginBgColor) {
            $safeColor = e($loginBgColor);
            $css .= <<<CSS
                .fi-simple-layout {
                    background-color: {$safeColor} !important;
                }
            CSS;
        }

        if ($loginLayout === 'split') {
            $css .= <<<'CSS'
                @media (min-width: 1024px) {
                    .fi-simple-layout {
                        flex-direction: row !important;
                        align-items: stretch !important;
                        min-height: 100vh !important;
                    }
                    .fi-simple-layout::before {
                        content: '' !important;
                        display: block !important;
                        flex: 1.2 !important;
                        background-image: inherit !important;
                        background-color: inherit !important;
                        background-size: cover !important;
                        background-position: center !important;
                        border-right: 1px solid rgba(229, 231, 235, 0.8) !important;
                    }
                    .dark .fi-simple-layout::before {
                        border-right-color: rgba(55, 65, 81, 0.4) !important;
                    }
                    .fi-simple-main-ctn {
                        flex: 1 !important;
                        background: white !important;
                        display: flex !important;
                        align-items: center !important;
                        justify-content: center !important;
                        padding: 2rem !important;
                    }
                    .dark .fi-simple-main-ctn {
                        background: var(--color-gray-950) !important;
                    }
                    .fi-simple-main {
                        max-width: 28rem !important;
                        width: 100% !important;
                        box-shadow: none !important;
                        border: none !important;
                        background: transparent !important;
                        margin: 0 !important;
                    }
                }
            CSS;
        }

        return $css;
    }

    private function boxedLayoutCss(): string
    {
        if (! ThemeSettings::isBoxedLayout()) {
            return '';
        }

        return <<<'CSS'

            /* Boxed Layout */
            .fi-main {
                max-width: 80rem !important;
                margin-left: auto !important;
                margin-right: auto !important;
            }
            .fi-main-ctn {
                max-width: 100%;
                overflow-x: hidden;
            }
        CSS;
    }

    private function sidebarPositionCss(): string
    {
        if (! ThemeSettings::isSidebarRight()) {
            return '';
        }

        return <<<'CSS'

            /* Sidebar Right */
            .fi-layout > *:has(.fi-sidebar) {
                order: 1 !important;
            }
            .fi-sidebar {
                left: auto !important;
                right: 0 !important;
            }
            .fi-sidebar.fi-sidebar-open {
                border-left: 1px solid var(--color-gray-200) !important;
                border-right: none !important;
            }
            .dark .fi-sidebar.fi-sidebar-open {
                border-left-color: var(--color-gray-800) !important;
                border-right: none !important;
            }
            .fi-main-ctn {
                order: 0 !important;
            }
            .fi-layout {
                display: flex !important;
                flex-direction: row !important;
            }

            @media (min-width: 1024px) {
                .fi-main-ctn-sidebar-open .fi-topbar-collapse-sidebar-btn-ctn {
                    left: auto !important;
                    right: 0.75rem !important;
                    transform: translateY(-50%) !important;
                }
            }
        CSS;
    }

    private function stickyTableActionsCss(): string
    {
        if (! $this->awrelPlugin->isStickyTableActionsEnabled()) {
            return '';
        }

        return <<<'CSS'

            /* Sticky Table Actions (injected at HEAD_END for guaranteed cascade over Filament app.css) */
            .fi-ta-ctn,
            [data-awrel-sticky-table] .fi-ta-ctn {
                content-visibility: visible !important;
                contain: none !important;
                min-width: 0 !important;
                max-width: 100% !important;
            }
            .fi-ta-content-ctn {
                overflow-x: auto !important;
                max-width: 100% !important;
                position: relative !important;
                scrollbar-width: thin;
            }
            .fi-ta-table {
                border-collapse: separate !important;
                border-spacing: 0 !important;
            }
            .fi-ta-table td.fi-ta-cell:has(.fi-ta-actions),
            .fi-ta-table td.fi-ta-actions-cell {
                position: sticky !important;
                right: 0 !important;
                z-index: 10 !important;
                white-space: nowrap !important;
                background-color: #ffffff !important;
                box-shadow: -8px 0 12px -4px rgba(0, 0, 0, 0.08) !important;
            }
            .dark .fi-ta-table td.fi-ta-cell:has(.fi-ta-actions),
            .dark .fi-ta-table td.fi-ta-actions-cell {
                background-color: color-mix(in srgb, var(--primary-900, #111827), #111827 80%) !important;
                box-shadow: -8px 0 14px -4px rgba(0, 0, 0, 0.45) !important;
            }
            .fi-ta-table tr:hover td.fi-ta-cell:has(.fi-ta-actions),
            .fi-ta-table tr:hover td.fi-ta-actions-cell {
                background-color: var(--color-gray-50, #f9fafb) !important;
            }
            .dark .fi-ta-table tr:hover td.fi-ta-cell:has(.fi-ta-actions),
            .dark .fi-ta-table tr:hover td.fi-ta-actions-cell {
                background-color: color-mix(in srgb, var(--primary-800, #1f2937), #111827 72%) !important;
            }
            .fi-ta-table th.fi-ta-actions-header-cell {
                position: sticky !important;
                right: 0 !important;
                z-index: 11 !important;
                background-color: var(--color-gray-50, #f9fafb) !important;
                box-shadow: -8px 0 12px -4px rgba(0, 0, 0, 0.08) !important;
            }
            .dark .fi-ta-table th.fi-ta-actions-header-cell {
                background-color: color-mix(in srgb, var(--primary-950, #111827), #111827 88%) !important;
                box-shadow: -8px 0 14px -4px rgba(0, 0, 0, 0.45) !important;
            }
            .fi-ta-table td.fi-ta-cell:has(.fi-ta-actions)::before,
            .fi-ta-table th.fi-ta-actions-header-cell::before {
                display: none !important;
            }
        CSS;
    }

    private function tableEnhancementsCss(): string
    {
        $css = '';

        if ($this->awrelPlugin->isTableStripedRowsEnabled()) {
            $css .= <<<'CSS'

                /* Striped Table Rows */
                .fi-ta-table tbody tr:nth-child(even) {
                    background-color: rgba(15, 23, 42, 0.025) !important;
                }
                .dark .fi-ta-table tbody tr:nth-child(even) {
                    background-color: rgba(255, 255, 255, 0.025) !important;
                }
            CSS;
        }

        if ($this->awrelPlugin->isTableHoverHighlightEnabled()) {
            $css .= <<<'CSS'

                /* Table Row Hover Glow */
                .fi-ta-table tbody tr {
                    transition: background-color 120ms ease;
                }
                .fi-ta-table tbody tr:hover {
                    background-color: color-mix(in srgb, var(--color-primary-500, #f59e0b) 7%, transparent) !important;
                }
                .dark .fi-ta-table tbody tr:hover {
                    background-color: color-mix(in srgb, var(--color-primary-500, #f59e0b) 11%, transparent) !important;
                }
            CSS;
        }

        return $css;
    }

    private function customCssTag(): string
    {
        $customCss = ThemeSettings::customCss();

        if (! $customCss) {
            return '';
        }

        $safeCss = str_ireplace('</style', '<\/style', $customCss);

        return "\n<style id=\"awrel-custom-css\">{$safeCss}</style>";
    }

    private function registerAnnouncementBanner(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::TOPBAR_BEFORE,
            function (): string {
                if (! ThemeSettings::isAnnouncementEnabled()) {
                    return '';
                }

                $text = ThemeSettings::announcementText();
                if (! $text) {
                    return '';
                }

                $color = e(ThemeSettings::announcementColor());
                $safeText = e($text);
                $hash = substr(md5($text), 0, 10);
                $dismissible = ThemeSettings::isAnnouncementDismissible();

                $dismissBtn = $dismissible
                    ? '<button type="button" class="awrel-announcement-close" aria-label="Dismiss announcement" data-awrel-dismiss-announcement>&times;</button>'
                    : '';

                return <<<HTML
                    <div class="awrel-announcement awrel-announcement-{$color}" data-awrel-announcement-id="{$hash}" role="region" aria-label="Announcement">
                        <span class="awrel-announcement-text">{$safeText}</span>
                        {$dismissBtn}
                    </div>
                HTML;
            },
        );
    }

    private function registerEnvironmentBadge(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
            function (): string {
                if (! $this->awrelPlugin->isEnvironmentBadgeEnabled()) {
                    return '';
                }

                $env = app()->environment();
                if ($env === 'production') {
                    return '';
                }

                $label = e(strtoupper($env));
                $variant = match ($env) {
                    'local' => 'local',
                    'staging' => 'staging',
                    'testing' => 'testing',
                    default => 'other',
                };

                return "<span class=\"awrel-env-badge awrel-env-{$variant}\" title=\"Current Laravel Environment: {$label}\"><span class=\"awrel-env-dot\"></span>{$label}</span>";
            },
        );
    }

    private function registerTopbarQuickControls(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::USER_MENU_BEFORE,
            function (): string {
                $buttons = '';

                if ($this->awrelPlugin->isCommandPaletteEnabled()) {
                    $buttons .= <<<'HTML'
                        <button type="button" class="awrel-topbar-cmd-btn" data-awrel-open-cmd title="Quick Command Palette (Ctrl+J / ⌘J)" aria-label="Open Command Palette">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="15" height="15" aria-hidden="true">
                                <path fill-rule="evenodd" d="M2 4.25A2.25 2.25 0 014.25 2h11.5A2.25 2.25 0 0118 4.25v11.5A2.25 2.25 0 0115.75 18H4.25A2.25 2.25 0 012 15.75V4.25zm4.03 6.28a.75.75 0 00-1.06-1.06L3.22 11.22a.75.75 0 000 1.06l1.75 1.75a.75.75 0 101.06-1.06l-1.22-1.22 1.22-1.22zm3.72 2.97a.75.75 0 000 1.5h4.5a.75.75 0 000-1.5h-4.5z" clip-rule="evenodd" />
                            </svg>
                            <span class="awrel-cmd-label">Commands</span>
                            <kbd>⌘J</kbd>
                        </button>
                    HTML;
                }

                if ($this->awrelPlugin->isPinnedFavoritesEnabled()) {
                    $buttons .= <<<'HTML'
                        <button type="button" class="awrel-topbar-quick-btn" data-awrel-toggle-pin title="Pin / Favorite Current Page" aria-label="Pin current page to favorites">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="17" height="17" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    HTML;
                }

                if ($this->awrelPlugin->isZenModeEnabled()) {
                    $buttons .= <<<'HTML'
                        <button type="button" class="awrel-topbar-quick-btn" data-awrel-toggle-zen title="Zen Focus Mode (Alt+Shift+Z)" aria-label="Toggle Zen Focus Mode">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18" aria-hidden="true">
                                <path d="M13.28 7.78l3.22-3.22v2.69a.75.75 0 001.5 0v-4.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 000 1.5h2.69l-3.22 3.22a.75.75 0 001.06 1.06zM2 17.25v-4.5a.75.75 0 011.5 0v2.69l3.22-3.22a.75.75 0 011.06 1.06L4.56 16.5h2.69a.75.75 0 010 1.5h-4.5a.75.75 0 01-.75-.75z" />
                            </svg>
                        </button>
                    HTML;
                }

                if ($this->awrelPlugin->isQuickThemeSwitcherEnabled()) {
                    $buttons .= <<<'HTML'
                        <button type="button" class="awrel-topbar-quick-btn" data-awrel-toggle-theme title="Switch Light / Dark Mode (Alt+Shift+D)" aria-label="Toggle color mode">
                            <svg class="awrel-icon-sun" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18" aria-hidden="true">
                                <path d="M10 2a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0v-1.5A.75.75 0 0110 2zM10 15a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0v-1.5A.75.75 0 0110 15zM10 7a3 3 0 100 6 3 3 0 000-6zM15.657 5.404a.75.75 0 10-1.06-1.06l-1.061 1.06a.75.75 0 001.06 1.06l1.06-1.06zM6.464 14.596a.75.75 0 10-1.06-1.06l-1.06 1.06a.75.75 0 001.06 1.06l1.06-1.06zM18 10a.75.75 0 01-.75.75h-1.5a.75.75 0 010-1.5h1.5A.75.75 0 0118 10zM5 10a.75.75 0 01-.75.75h-1.5a.75.75 0 010-1.5h1.5A.75.75 0 015 10zM14.596 15.657a.75.75 0 001.06-1.06l-1.06-1.061a.75.75 0 10-1.06 1.06l1.06 1.06zM5.404 6.464a.75.75 0 001.06-1.06l-1.06-1.06a.75.75 0 10-1.061 1.06l1.06 1.06z" />
                            </svg>
                            <svg class="awrel-icon-moon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="18" height="18" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.455 2.004a.75.75 0 01.26.77 7 7 0 009.958 7.967.75.75 0 011.067.853A8.5 8.5 0 116.647 1.921a.75.75 0 01.808.083z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    HTML;
                }

                if ($buttons === '') {
                    return '';
                }

                return "<div class=\"awrel-topbar-quick-group\">{$buttons}</div>";
            },
        );
    }

    private function registerCustomFooter(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::FOOTER,
            function (): string {
                $text = ThemeSettings::footerText();
                if (! $text) {
                    return '';
                }

                $rendered = e(str_replace('{year}', date('Y'), $text));

                return "<footer class=\"awrel-footer\">{$rendered}</footer>";
            },
        );
    }
}
