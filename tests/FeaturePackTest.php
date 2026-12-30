<?php

namespace Khoirulaksara\Awrel\Tests;

use Filament\Panel;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use Khoirulaksara\Awrel\AwrelPlugin;
use Khoirulaksara\Awrel\Filament\Widgets\AwrelQuickLinksWidget;
use Khoirulaksara\Awrel\Filament\Widgets\AwrelRecentActivityWidget;
use Khoirulaksara\Awrel\Filament\Widgets\AwrelWelcomeWidget;
use Khoirulaksara\Awrel\Helpers\ShieldBridge;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Helpers\UserPreferences;
use Khoirulaksara\Awrel\Services\HookRegistrar;
use PHPUnit\Framework\TestCase;

class FeaturePackTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $app = new Application(dirname(__DIR__));
        $app->instance('config', new Repository([
            'awrel' => require __DIR__.'/../config/awrel.php',
        ]));
        Container::setInstance($app);

        ThemeSettings::forTenant(null);
        ThemeSettings::flush();
        UserPreferences::flush();
    }

    protected function tearDown(): void
    {
        ThemeSettings::forTenant(null);
        ThemeSettings::flush();
        UserPreferences::flush();
        Container::setInstance(null);
        parent::tearDown();
    }

    public function test_theme_only_mode_disables_dashboard_widgets_and_user_preferences(): void
    {
        $plugin = AwrelPlugin::make()->themeOnly();

        $this->assertFalse($plugin->isDashboardWidgetsEnabled());
        $this->assertFalse($plugin->isHideDefaultWidgetsEnabled());
        $this->assertFalse($plugin->isPerUserPreferencesEnabled());
        $this->assertFalse($plugin->isProfilePageEnabled());
        $this->assertFalse($plugin->isShieldEnabled());
        $this->assertSame([], $plugin->getWidgets());
    }

    public function test_dashboard_widgets_can_be_toggled_per_panel_instance(): void
    {
        $enabled = AwrelPlugin::make()->dashboardWidgets(true)->hideDefaultWidgets(true);
        $disabled = AwrelPlugin::make()->dashboardWidgets(false)->hideDefaultWidgets(false);

        $this->assertSame([
            AwrelWelcomeWidget::class,
            AwrelQuickLinksWidget::class,
            AwrelRecentActivityWidget::class,
        ], $enabled->getWidgets());
        $this->assertTrue($enabled->isHideDefaultWidgetsEnabled());

        $this->assertSame([], $disabled->getWidgets());
        $this->assertFalse($disabled->isHideDefaultWidgetsEnabled());
    }

    public function test_login_builder_and_hide_default_widgets_css_are_panel_scoped(): void
    {
        ThemeSettings::setOverride([
            'login_layout' => 'glass',
            'login_gradient' => 'aurora',
            'border_radius' => 'none',
            'primary_color' => '#6366f1',
            'font_family' => 'system-ui',
        ]);

        $panel = Panel::make()->id('admin');
        $plugin = AwrelPlugin::make()->hideDefaultWidgets(true);
        $css = (new HookRegistrar($plugin, $panel))->renderHeadStyles();

        $this->assertStringContainsString('--awrel-border-radius: 0px;', $css);
        $this->assertStringContainsString('html[data-awrel-theme] .fi-simple-layout', $css);
        $this->assertStringContainsString('backdrop-filter: blur(20px)', $css);
        $this->assertStringContainsString('html[data-awrel-theme] .fi-grid-col:has(.fi-account-widget):not(:has(.fi-grid))', $css);
        $this->assertStringContainsString('html[data-awrel-theme] .fi-grid-col:has(.fi-filament-info-widget):not(:has(.fi-grid))', $css);

        $pluginKeepDefaults = AwrelPlugin::make()->hideDefaultWidgets(false);
        $cssKeepDefaults = (new HookRegistrar($pluginKeepDefaults, $panel))->renderHeadStyles();
        $this->assertStringNotContainsString('.fi-filament-info-widget', $cssKeepDefaults);
    }

    public function test_multi_tenant_scope_isolates_settings_between_tenants(): void
    {
        ThemeSettings::forTenant('acme');
        ThemeSettings::setOverride(['primary_color' => '#10b981', 'brand_name' => 'Acme Corp']);

        ThemeSettings::forTenant('globex');
        ThemeSettings::setOverride(['primary_color' => '#6366f1', 'brand_name' => 'Globex Inc']);

        ThemeSettings::forTenant('acme');
        $this->assertSame('#10b981', ThemeSettings::primaryColor());
        $this->assertSame('Acme Corp', ThemeSettings::brandName());

        ThemeSettings::forTenant('globex');
        $this->assertSame('#6366f1', ThemeSettings::primaryColor());
        $this->assertSame('Globex Inc', ThemeSettings::brandName());
    }

    public function test_user_preferences_only_allow_safe_visual_keys(): void
    {
        UserPreferences::setOverride([
            'density' => 'compact',
            'sidebar_position' => 'right',
            'primary_color' => '#ff0000',
            'logo_path' => 'hacked.png',
        ], 42);

        $prefs = UserPreferences::all(42);

        $this->assertSame('compact', $prefs['density']);
        $this->assertSame('right', $prefs['sidebar_position']);
        $this->assertArrayNotHasKey('primary_color', $prefs);
        $this->assertArrayNotHasKey('logo_path', $prefs);
    }

    public function test_shield_bridge_gracefully_allows_access_when_shield_is_not_installed(): void
    {
        $this->assertTrue(ShieldBridge::canAccessPage(AwrelWelcomeWidget::class));
        $this->assertTrue(ShieldBridge::canViewWidget(AwrelWelcomeWidget::class));
        $this->assertSame([], ShieldBridge::userRoles(new \stdClass()));

        $plugin = AwrelPlugin::make()->profilePage(true)->withShield(true);
        $this->assertTrue($plugin->isProfilePageEnabled());
        $this->assertTrue($plugin->isShieldEnabled());
    }
}
