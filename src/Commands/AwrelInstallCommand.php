<?php

namespace Khoirulaksara\Awrel\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Khoirulaksara\Awrel\Helpers\AwrelActivity;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Models\AwrelSetting;

class AwrelInstallCommand extends Command
{
    protected $signature = 'awrel:install
                            {--panel=Admin : The Filament panel provider name (e.g. Admin)}
                            {--force : Force re-publish all assets}';

    protected $description = 'Install Awrel Theme (publish assets, run migration, seed defaults, auto-wire plugin)';

    public function handle(): int
    {
        $this->components->info('Installing Awrel Theme...');

        $this->components->task('Publishing public assets', function (): bool {
            $this->callSilently('vendor:publish', [
                '--tag' => 'awrel-public',
                '--force' => (bool) $this->option('force'),
            ]);

            return true;
        });

        $this->components->task('Running migrations', function (): bool {
            if (! Schema::hasTable('awrel_settings')) {
                DB::table('migrations')
                    ->where('migration', 'like', '%create_awrel_settings_table%')
                    ->delete();
            }

            if (! Schema::hasTable('awrel_activity_logs')) {
                DB::table('migrations')
                    ->where('migration', 'like', '%create_awrel_activity_logs_table%')
                    ->delete();
            }

            if (! Schema::hasTable('awrel_table_views')) {
                DB::table('migrations')
                    ->where('migration', 'like', '%create_awrel_table_views_table%')
                    ->delete();
            }

            $this->callSilently('migrate', ['--force' => true]);
            AwrelActivity::resetTableCheck();

            return true;
        });

        $this->components->task('Ensuring storage symlink', function (): string {
            if (File::exists(public_path('storage'))) {
                return 'Skipped (already linked)';
            }

            try {
                $this->callSilently('storage:link');

                return 'Linked';
            } catch (\Throwable) {
                return 'Skipped';
            }
        });

        $this->components->task('Seeding default settings', function (): string {
            if (! Schema::hasTable('awrel_settings')) {
                return 'Skipped (table not found)';
            }

            if (! AwrelSetting::query()->exists()) {
                AwrelSetting::query()->create(['settings' => ThemeSettings::defaults()]);
                ThemeSettings::flush();

                return 'Created';
            }

            return 'Skipped (already exists)';
        });

        $this->wireServiceProvider();
        $panelFile = $this->wirePanelPlugin();
        $this->fixViteConfig();

        $this->components->task('Syncing Filament assets', function (): bool {
            try {
                $this->callSilently('filament:assets');
            } catch (\Throwable) {
                return false;
            }

            return true;
        });

        AwrelActivity::log('system.installed', 'Awrel Theme installed and configured.');

        $this->components->info('Awrel Theme installed successfully.');

        if ($panelFile !== null) {
            $this->components->twoColumnDetail(
                '<fg=green;options=bold>Plugin registered</>',
                $panelFile,
            );
        }

        $this->components->twoColumnDetail(
            '<fg=green;options=bold>Service provider</>',
            'bootstrap/providers.php',
        );

        $this->newLine();
        $this->components->bulletList([
            'Login to your Filament panel and visit Settings > Awrel Theme Settings to customize.',
            'Try one-click Theme Presets, Live Preview, or press Alt+Shift+Z for Zen Mode.',
        ]);

        return self::SUCCESS;
    }

    /**
     * Register the service provider in bootstrap/providers.php (Laravel 11+).
     */
    protected function wireServiceProvider(): void
    {
        $path = base_path('bootstrap/providers.php');

        if (! File::exists($path)) {
            $this->components->warn(
                'bootstrap/providers.php not found. Skipping service provider registration.',
            );

            return;
        }

        $contents = File::get($path);
        $className = 'AwrelThemeServiceProvider';
        $useStatement = 'use Khoirulaksara\\Awrel\\'.$className.';';

        if (str_contains($contents, $className)) {
            $this->components->task(
                'Registering service provider',
                fn (): string => 'Skipped (already registered)',
            );

            return;
        }

        $contents = preg_replace(
            '/^(return\s+)/m',
            $useStatement."\n\n$1",
            $contents,
            1,
        ) ?? $contents;

        $contents = preg_replace(
            '/(return\s+\[)/',
            "$1\n    ".$className.'::class,',
            $contents,
            1,
        ) ?? $contents;

        File::put($path, $contents);

        $this->components->task(
            'Registering service provider',
            fn (): string => 'Registered',
        );
    }

    /**
     * Add AwrelPlugin to the target Filament PanelProvider.
     */
    protected function wirePanelPlugin(): ?string
    {
        $panelPath = $this->resolvePanelProviderPath();

        if ($panelPath === null) {
            $this->components->warn(
                'No Filament PanelProvider found. Add ->plugin(AwrelPlugin::make()) manually to your panel.',
            );

            return null;
        }

        $contents = File::get($panelPath);
        $import = 'use Khoirulaksara\\Awrel\\AwrelPlugin;';
        $changed = false;

        if (! str_contains($contents, $import)) {
            if (preg_match_all('/^(use\s+.+;)$/m', $contents, $matches, PREG_OFFSET_CAPTURE)) {
                $lastUse = end($matches[0]);
                $pos = $lastUse[1] + strlen($lastUse[0]);
                $contents = substr_replace($contents, "\n".$import, $pos, 0);
                $changed = true;
            }
        }

        if (! str_contains($contents, 'AwrelPlugin::make()')) {
            $returnPos = strpos($contents, 'return $panel');

            if ($returnPos === false) {
                $this->components->warn("Could not find 'return \$panel' in ".basename($panelPath).'.');

                return basename($panelPath);
            }

            $searchStart = $returnPos;
            $closingPos = false;

            while (($found = strpos($contents, ');', $searchStart)) !== false) {
                $closingPos = $found;
                $searchStart = $found + 1;
            }

            if ($closingPos === false) {
                $this->components->warn("Could not find closing ');' in ".basename($panelPath).'.');

                return basename($panelPath);
            }

            $contents = substr_replace(
                $contents,
                ")\n            ->plugin(AwrelPlugin::make());",
                $closingPos,
                2,
            );
            $changed = true;
        }

        if ($changed) {
            File::put($panelPath, $contents);
            $this->components->task(
                'Wiring plugin to panel',
                fn (): string => 'Updated '.basename($panelPath),
            );
        } else {
            $this->components->task(
                'Wiring plugin to panel',
                fn (): string => 'Skipped (already configured)',
            );
        }

        return basename($panelPath);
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

    /**
     * Remove any stale vendor-path CSS references from old installs in vite.config.js.
     */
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
}
