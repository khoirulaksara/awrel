<?php

namespace Khoirulaksara\Awrel\Filament\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Khoirulaksara\Awrel\Helpers\AwrelActivity;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;

class SystemToolsPage extends Page
{
    protected string $view = 'awrel::filament.pages.system-tools-page';

    protected static ?string $title = 'System Tools';

    protected ?string $heading = 'System Tools';

    protected ?string $subheading = 'Environment status and cache management.';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-wrench-screwdriver';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Settings';
    }

    public static function getNavigationSort(): ?int
    {
        return 12;
    }

    /**
     * @return array<string, mixed>
     */
    public function getSystemMetrics(): array
    {
        $diskFree = @disk_free_space(base_path());
        $diskTotal = @disk_total_space(base_path());
        $diskFreeGb = is_numeric($diskFree) ? round($diskFree / 1073741824, 2).' GB' : 'N/A';
        $diskTotalGb = is_numeric($diskTotal) ? round($diskTotal / 1073741824, 2).' GB' : 'N/A';

        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
            'debug_mode' => (bool) config('app.debug'),
            'cache_driver' => (string) config('cache.default'),
            'session_driver' => (string) config('session.driver'),
            'queue_driver' => (string) config('queue.default'),
            'db_connection' => (string) config('database.default'),
            'timezone' => (string) config('app.timezone'),
            'memory_usage' => round(memory_get_usage(true) / 1048576, 1).' MB',
            'disk_free' => $diskFreeGb,
            'disk_total' => $diskTotalGb,
            'storage_linked' => File::exists(public_path('storage')),
        ];
    }

    public function runArtisanAction(string $action): void
    {
        match ($action) {
            'cache_clear' => $this->executeCommand('cache:clear', 'Application cache cleared.'),
            'view_clear' => $this->executeCommand('view:clear', 'Compiled Blade views cleared.'),
            'optimize_clear' => $this->executeCommand('optimize:clear', 'All caches (config, routes, views, events) cleared.'),
            'optimize' => $this->executeCommand('optimize', 'Application config, routes, and events cached.'),
            'storage_link' => $this->executeCommand('storage:link', 'Public storage symlink created.'),
            'flush_awrel' => $this->flushAwrelCache(),
            default => null,
        };
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('clearAllCaches')
                ->label('Clear All Caches')
                ->icon('heroicon-m-sparkles')
                ->color('primary')
                ->action(fn () => $this->runArtisanAction('optimize_clear')),
        ];
    }

    private function executeCommand(string $command, string $message): void
    {
        try {
            Artisan::call($command);
            AwrelActivity::log('system.command', "Ran php artisan {$command}");

            Notification::make()
                ->title($message)
                ->success()
                ->send();

            // Redirect after view/optimize cache operations so Livewire does not
            // attempt to diff nested components against freshly deleted compiled views.
            if (in_array($command, ['optimize:clear', 'view:clear', 'optimize'], true)) {
                $this->redirect(static::getUrl(), navigate: false);
            }
        } catch (\Throwable $e) {
            Notification::make()
                ->title("Failed to run {$command}")
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    private function flushAwrelCache(): void
    {
        ThemeSettings::flush();
        AwrelActivity::log('system.cache', 'Flushed Awrel theme settings cache.');

        Notification::make()
            ->title('Awrel settings cache flushed.')
            ->success()
            ->send();
    }
}
