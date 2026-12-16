<?php

namespace Khoirulaksara\Awrel\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;

class AwrelUninstallCommand extends Command
{
    protected $signature = 'awrel:uninstall
                            {--panel=Admin : The Filament panel provider name (e.g. Admin)}
                            {--force : Skip confirmation prompt}';

    protected $description = 'Uninstall Awrel Theme and revert all auto-wired changes';

    public function handle(): int
    {
        if (
            ! $this->option('force') &&
            ! $this->confirm(
                'This will remove all Awrel Theme files, settings, database table, and revert all configuration changes. Continue?',
            )
        ) {
            return self::SUCCESS;
        }

        $this->components->info('Uninstalling Awrel Theme...');

        $this->revertPanelPlugin();
        $this->revertServiceProvider();
        $this->restoreThemeCss();
        $this->dropSettingsTable();
        $this->removePublishedAssets();
        $this->fixViteConfig();

        ThemeSettings::flush();

        $this->components->info('Awrel Theme uninstalled successfully.');

        return self::SUCCESS;
    }

    protected function revertPanelPlugin(): void
    {
        $panelPath = $this->resolvePanelProviderPath();

        if ($panelPath === null) {
            $this->components->warn(
                'No Filament PanelProvider found. Skipping panel cleanup.',
            );

            return;
        }

        $contents = File::get($panelPath);
        $original = $contents;

        $contents = preg_replace(
            '/^use Khoirulaksara\\\\Awrel\\\\AwrelPlugin;\s*\R?/m',
            '',
            $contents,
        ) ?? $contents;

        $contents = preg_replace(
            '/^use Khoirulaksara\\\\Awrel\\\\Filament\\\\Pages\\\\ThemeSettingsPage;\s*\R?/m',
            '',
            $contents,
        ) ?? $contents;

        // Safely remove single-line or multi-line ->plugin(AwrelPlugin::make()...) without consuming the statement terminator.
        $contents = preg_replace(
            '/\s*->plugin\(\s*AwrelPlugin::make\(\)(?:\s*->[a-zA-Z0-9_]+\([^)]*\))*\s*\)/s',
            '',
            $contents,
        ) ?? $contents;

        $contents = preg_replace(
            '/,\s*ThemeSettingsPage::class/',
            '',
            $contents,
        ) ?? $contents;

        $contents = preg_replace("/\n{3,}/", "\n\n", $contents) ?? $contents;

        $changed = $contents !== $original;
        if ($changed) {
            File::put($panelPath, $contents);
        }

        $this->components->task(
            'Reverting plugin registration',
            fn (): string => $changed
                ? 'Removed from '.basename($panelPath)
                : 'Skipped (not found)',
        );
    }

    protected function revertServiceProvider(): void
    {
        $path = base_path('bootstrap/providers.php');

        if (! File::exists($path)) {
            $this->components->warn('bootstrap/providers.php not found. Skipping.');

            return;
        }

        $contents = File::get($path);
        $original = $contents;

        $contents = preg_replace(
            '/^use Khoirulaksara\\\\Awrel\\\\AwrelThemeServiceProvider;\s*\R?/m',
            '',
            $contents,
        ) ?? $contents;

        $contents = preg_replace(
            '/\s+AwrelThemeServiceProvider::class,\s*/',
            "\n",
            $contents,
        ) ?? $contents;

        $contents = preg_replace("/\n{3,}/", "\n\n", $contents) ?? $contents;

        $changed = $contents !== $original;
        if ($changed) {
            File::put($path, $contents);
        }

        $this->components->task(
            'Reverting service provider',
            fn (): string => $changed
                ? 'Removed from bootstrap/providers.php'
                : 'Skipped (not found)',
        );
    }

    protected function restoreThemeCss(): void
    {
        $target = resource_path('css/filament/admin/theme.css');
        $backup = $target.'.awrel-backup';

        if (File::exists($backup)) {
            File::move($backup, $target);

            $this->components->task(
                'Restoring theme CSS',
                fn (): string => 'Restored from backup',
            );
        } else {
            $this->components->task('Theme CSS', fn (): string => 'Skipped (no backup found)');
        }
    }

    protected function dropSettingsTable(): void
    {
        $dropped = [];

        foreach (['awrel_settings', 'awrel_activity_logs', 'awrel_table_views'] as $table) {
            if (Schema::hasTable($table)) {
                Schema::dropIfExists($table);
                $dropped[] = $table;
            }
        }

        if ($dropped !== []) {
            try {
                DB::table('migrations')
                    ->where('migration', 'like', '%awrel%')
                    ->delete();
            } catch (\Throwable) {
                // Ignore if migrations table is unavailable.
            }

            $this->components->task(
                'Dropping Awrel tables',
                fn (): string => 'Dropped '.implode(', ', $dropped),
            );
        } else {
            $this->components->task(
                'Dropping Awrel tables',
                fn (): string => 'Skipped (tables not found)',
            );
        }
    }

    protected function removePublishedAssets(): void
    {
        $paths = [
            config_path('awrel.php'),
            resource_path('views/vendor/awrel'),
            resource_path('js/vendor/awrel'),
            public_path('vendor/awrel'),
            public_path('css/khoirulaksara/awrel'),
            public_path('js/khoirulaksara/awrel'),
        ];

        $count = 0;
        foreach ($paths as $path) {
            if (File::isFile($path)) {
                File::delete($path);
                $count++;
            } elseif (File::isDirectory($path)) {
                File::deleteDirectory($path);
                $count++;
            }
        }

        $this->components->task(
            'Removing published assets',
            fn (): string => "Removed {$count} assets",
        );
    }

    protected function fixViteConfig(): void
    {
        $vitePath = base_path('vite.config.js');

        if (! File::exists($vitePath)) {
            return;
        }

        $contents = File::get($vitePath);
        $original = $contents;

        $contents = preg_replace(
            '/\s*[\'"][^\'"]*resources\/css\/vendor\/awrel[^\'"]*[\'"][,\s]*\n?/',
            "\n",
            $contents,
        ) ?? $contents;

        $contents = preg_replace("/\n{3,}/", "\n\n", $contents) ?? $contents;

        if ($contents !== $original) {
            File::put($vitePath, $contents);
        }
    }

    protected function resolvePanelProviderPath(): ?string
    {
        $panelName = ucfirst((string) $this->option('panel'));
        $preferred = app_path("Providers/Filament/{$panelName}PanelProvider.php");

        if (File::exists($preferred)) {
            return $preferred;
        }

        $directory = app_path('Providers/Filament');
        if (! File::isDirectory($directory)) {
            return null;
        }

        foreach (File::glob($directory.'/*PanelProvider.php') as $candidate) {
            return $candidate;
        }

        return null;
    }
}
