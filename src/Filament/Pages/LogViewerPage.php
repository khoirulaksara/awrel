<?php

namespace Khoirulaksara\Awrel\Filament\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\File;
use Khoirulaksara\Awrel\Helpers\AwrelActivity;
use Khoirulaksara\Awrel\Helpers\ShieldBridge;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Services\PhosphorIcons;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LogViewerPage extends Page
{
    private const MAX_READ_BYTES = 524288; // 512 KB tail for fast, low-memory parsing

    private const MAX_ENTRIES = 150;

    protected string $view = 'awrel::filament.pages.log-viewer-page';

    protected static ?string $title = 'Log Viewer';

    protected ?string $heading = 'Log Viewer';

    protected ?string $subheading = 'Recent entries from storage/logs.';

    public string $selectedFile = 'laravel.log';

    public string $levelFilter = 'ALL';

    public string $search = '';

    public static function canAccess(): bool
    {
        return ShieldBridge::canAccessPage(static::class);
    }

    public static function getNavigationIcon(): string|Htmlable|null
    {
        return ThemeSettings::isPhosphorIconsEnabled()
            ? PhosphorIcons::svg('terminal', 'fi-icon fi-size-lg')
            : 'heroicon-o-document-magnifying-glass';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Settings';
    }

    public static function getNavigationSort(): ?int
    {
        return 13;
    }

    public function mount(): void
    {
        $files = $this->getAvailableLogFiles();
        if ($files !== [] && ! in_array($this->selectedFile, $files, true)) {
            $this->selectedFile = $files[0];
        }
    }

    /**
     * @return list<string>
     */
    public function getAvailableLogFiles(): array
    {
        $dir = storage_path('logs');
        if (! File::isDirectory($dir)) {
            return [];
        }

        $files = [];
        foreach (File::glob($dir.'/*.log') as $path) {
            $files[] = basename($path);
        }

        rsort($files);

        return $files;
    }

    /**
     * @return array<int, array{timestamp: string, env: string, level: string, message: string, trace: string}>
     */
    public function getLogEntries(): array
    {
        $path = $this->resolveSafeLogPath();
        if ($path === null || ! File::isFile($path)) {
            return [];
        }

        $content = $this->readFileTail($path, self::MAX_READ_BYTES);
        if ($content === '') {
            return [];
        }

        $pattern = '/^\[(\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2})\]\s+([a-zA-Z0-9_-]+)\.([A-Z]+):\s*(.*)$/m';
        preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE);

        $count = count($matches[0]);
        if ($count === 0) {
            return [];
        }

        $entries = [];
        for ($i = 0; $i < $count; $i++) {
            $start = $matches[0][$i][1] + strlen($matches[0][$i][0]);
            $end = $i + 1 < $count ? $matches[0][$i + 1][1] : strlen($content);
            $trace = trim(substr($content, $start, max(0, $end - $start)));

            $level = strtoupper($matches[3][$i][0]);
            $message = trim($matches[4][$i][0]);

            if ($this->levelFilter !== 'ALL' && $level !== $this->levelFilter) {
                continue;
            }

            if ($this->search !== '') {
                $needle = mb_strtolower($this->search);
                $haystack = mb_strtolower($message."\n".$trace);
                if (! str_contains($haystack, $needle)) {
                    continue;
                }
            }

            $entries[] = [
                'timestamp' => $matches[1][$i][0],
                'env' => $matches[2][$i][0],
                'level' => $level,
                'message' => $message,
                'trace' => $trace,
            ];
        }

        return array_slice(array_reverse($entries), 0, self::MAX_ENTRIES);
    }

    public function getSelectedFileSize(): string
    {
        $path = $this->resolveSafeLogPath();
        if ($path === null || ! File::isFile($path)) {
            return '0 KB';
        }

        $bytes = File::size($path);

        return $bytes >= 1048576
            ? round($bytes / 1048576, 2).' MB'
            : round($bytes / 1024, 1).' KB';
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadLog')
                ->label('Download .log')
                ->icon('heroicon-m-arrow-down-tray')
                ->color('gray')
                ->action(function (): ?BinaryFileResponse {
                    $path = $this->resolveSafeLogPath();
                    if ($path === null || ! File::isFile($path)) {
                        Notification::make()
                            ->title('Log file not found.')
                            ->warning()
                            ->send();

                        return null;
                    }

                    return response()->download($path, basename($path));
                }),
            Action::make('clearLog')
                ->label('Clear Log File')
                ->icon('heroicon-m-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription('This will truncate the selected log file to 0 bytes.')
                ->action(function (): void {
                    $path = $this->resolveSafeLogPath();
                    if ($path !== null && File::isFile($path)) {
                        File::put($path, '');
                        AwrelActivity::log('system.log_cleared', 'Cleared log file: '.basename($path));

                        Notification::make()
                            ->title('Log file cleared: '.basename($path))
                            ->success()
                            ->send();
                    }
                }),
        ];
    }

    private function resolveSafeLogPath(): ?string
    {
        $filename = basename($this->selectedFile);
        if ($filename === '' || ! str_ends_with($filename, '.log')) {
            return null;
        }

        return storage_path('logs/'.$filename);
    }

    private function readFileTail(string $path, int $maxBytes): string
    {
        $size = filesize($path);
        if ($size === false || $size === 0) {
            return '';
        }

        $handle = @fopen($path, 'rb');
        if ($handle === false) {
            return '';
        }

        try {
            if ($size > $maxBytes) {
                fseek($handle, -$maxBytes, SEEK_END);
                // Skip partial first line
                fgets($handle);
            }

            return (string) stream_get_contents($handle);
        } finally {
            fclose($handle);
        }
    }
}
