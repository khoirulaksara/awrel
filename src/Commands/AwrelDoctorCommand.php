<?php

namespace Khoirulaksara\Awrel\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AwrelDoctorCommand extends Command
{
    protected $signature = 'awrel:doctor';

    protected $description = 'Diagnose Awrel Theme installation, database tables, assets, and Laravel 11.28+ compatibility';

    public function handle(): int
    {
        $this->components->info('Running Awrel Diagnostics...');

        $checks = [
            'PHP >= 8.2' => version_compare(PHP_VERSION, '8.2.0', '>='),
            'Laravel >= 11.28' => version_compare(app()->version(), '11.28.0', '>='),
            'Table: awrel_settings' => $this->tableExists('awrel_settings'),
            'Table: awrel_activity_logs' => $this->tableExists('awrel_activity_logs'),
            'Table: awrel_table_views' => $this->tableExists('awrel_table_views'),
            'Service Provider in bootstrap/providers.php' => $this->fileContains(base_path('bootstrap/providers.php'), 'AwrelThemeServiceProvider'),
            'Published CSS (awrel-styles.css)' => File::exists(public_path('css/khoirulaksara/awrel/awrel-styles.css')),
            'Published JS (awrel-scripts.js)' => File::exists(public_path('js/khoirulaksara/awrel/awrel-scripts.js')),
            'Storage Symlink (public/storage)' => File::exists(public_path('storage')),
        ];

        $passed = true;

        foreach ($checks as $label => $ok) {
            if (! $ok) {
                $passed = false;
            }

            $this->components->twoColumnDetail(
                $label,
                $ok ? '<fg=green;options=bold>PASS</>' : '<fg=red;options=bold>FAIL</>',
            );
        }

        $this->newLine();

        if ($passed) {
            $this->components->info('All Awrel diagnostics passed!');

            return self::SUCCESS;
        }

        $this->components->warn('Some checks failed. Run "php artisan awrel:install" to repair automatically.');

        return self::FAILURE;
    }

    private function tableExists(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (\Throwable) {
            return false;
        }
    }

    private function fileContains(string $path, string $needle): bool
    {
        return File::exists($path) && str_contains(File::get($path), $needle);
    }
}
