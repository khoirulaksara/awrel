<?php

namespace Khoirulaksara\Awrel\Tests;

use Filament\Panel;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Foundation\Application;
use Khoirulaksara\Awrel\AwrelPlugin;
use Khoirulaksara\Awrel\AwrelThemeServiceProvider;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Services\HookRegistrar;
use PHPUnit\Framework\TestCase;

class PanelIsolationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $app = new Application(dirname(__DIR__));
        $app->instance('config', new Repository([
            'awrel' => require __DIR__.'/../config/awrel.php',
        ]));
        Container::setInstance($app);
        ThemeSettings::flush();
    }

    protected function tearDown(): void
    {
        ThemeSettings::flush();
        Container::setInstance(null);
        parent::tearDown();
    }
    public function test_make_returns_independent_instances_for_multi_panel_setups(): void
    {
        $adminPlugin = AwrelPlugin::make()
            ->preset('midnight-indigo')
            ->layoutOverrides(true);

        $appPlugin = AwrelPlugin::make()
            ->themeOnly()
            ->colors('#10b981')
            ->font(false);

        $this->assertNotSame($adminPlugin, $appPlugin);
        $this->assertTrue($adminPlugin->hasLayoutOverrides());
        $this->assertFalse($appPlugin->hasLayoutOverrides());
        $this->assertTrue($adminPlugin->shouldManageFont());
        $this->assertFalse($appPlugin->shouldManageFont());
        $this->assertSame('#10b981', $appPlugin->resolvedPrimaryColor());
    }

    public function test_theme_only_disables_extra_pages_and_global_widgets(): void
    {
        $plugin = AwrelPlugin::make()->themeOnly();

        $this->assertSame([], $plugin->getPages());
        $this->assertFalse($plugin->hasLayoutOverrides());
        $this->assertFalse($plugin->isFloatingCustomizerEnabled());
        $this->assertFalse($plugin->isCommandPaletteEnabled());
        $this->assertFalse($plugin->isSavedTableViewsEnabled());
        $this->assertFalse($plugin->isPinnedFavoritesEnabled());
        $this->assertFalse($plugin->isEnvironmentBadgeEnabled());
        $this->assertFalse($plugin->isSpaModeEnabled());
    }

    public function test_colors_and_font_can_be_disabled_for_theme_switchers(): void
    {
        $plugin = AwrelPlugin::make()
            ->colors(false)
            ->font(false);

        $this->assertFalse($plugin->shouldManageColors());
        $this->assertNull($plugin->resolvedPrimaryColor());
        $this->assertFalse($plugin->shouldManageFont());
    }

    public function test_assets_helper_supports_css_only_mode(): void
    {
        $fullAssets = AwrelThemeServiceProvider::assets(includeScripts: true);
        $cssOnlyAssets = AwrelThemeServiceProvider::assets(includeScripts: false);

        $this->assertCount(5, $fullAssets);
        $this->assertCount(1, $cssOnlyAssets);
        $this->assertSame('awrel-styles', $cssOnlyAssets[0]->getId());
    }

    public function test_hook_registrar_scopes_dynamic_styles_under_data_awrel_theme(): void
    {
        ThemeSettings::setOverride([
            'primary_color' => '#6366f1',
            'font_family' => 'Inter',
            'border_radius' => 'xl',
            'sidebar_width' => 256,
            'boxed_layout' => true,
            'sidebar_position' => 'right',
            'sticky_table_actions' => true,
        ]);

        $panel = new Panel();
        $panel->id('admin');
        $plugin = AwrelPlugin::make()
            ->layoutOverrides(false)
            ->font(false)
            ->colors(false);

        $html = (new HookRegistrar($plugin, $panel))->renderHeadStyles();

        $this->assertStringContainsString('html[data-awrel-theme]', $html);
        $this->assertStringNotContainsString(':root {', $html);
        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
        $this->assertStringNotContainsString('--color-primary-500:', $html);
        $this->assertStringNotContainsString('/* Boxed Layout */', $html);
        $this->assertStringNotContainsString('/* Sidebar Right */', $html);
    }
}
