<?php

namespace Khoirulaksara\Awrel\Filament\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Khoirulaksara\Awrel\Helpers\AwrelActivity;
use Khoirulaksara\Awrel\Helpers\ShieldBridge;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Models\AwrelActivityLog;
use Khoirulaksara\Awrel\Services\PhosphorIcons;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'awrel::filament.pages.activity-log-page';

    protected static ?string $title = 'Activity Logs';

    protected ?string $heading = 'Activity Logs';

    protected ?string $subheading = 'Sign-ins, failed logins, theme changes, and system commands.';

    public static function canAccess(): bool
    {
        return ShieldBridge::canAccessPage(static::class);
    }

    public static function getNavigationIcon(): string|Htmlable|null
    {
        return ThemeSettings::isPhosphorIconsEnabled()
            ? PhosphorIcons::svg('clipboard', 'fi-icon fi-size-lg')
            : 'heroicon-o-clipboard-document-list';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Settings';
    }

    public static function getNavigationSort(): ?int
    {
        return 11;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(AwrelActivityLog::query())
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('event')
                    ->label('Event')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state === 'auth.login' => 'success',
                        $state === 'auth.failed' => 'danger',
                        $state === 'auth.logout' => 'gray',
                        str_starts_with($state, 'system.') => 'info',
                        str_starts_with($state, 'theme.') => 'primary',
                        default => 'warning',
                    })
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('user_name')
                    ->label('User')
                    ->placeholder('System / Guest')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->copyable()
                    ->placeholder('—')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('Time')
                    ->since()
                    ->tooltip(fn (AwrelActivityLog $record): string => $record->created_at->format('Y-m-d H:i:s'))
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->label('Event Type')
                    ->options(fn (): array => AwrelActivityLog::query()
                        ->select('event')
                        ->distinct()
                        ->orderBy('event')
                        ->pluck('event', 'event')
                        ->all()),
            ])
            ->paginated([15, 25, 50, 100]);
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Export CSV')
                ->icon('heroicon-m-arrow-down-tray')
                ->color('gray')
                ->action(fn (): StreamedResponse => $this->exportCsv()),
            Action::make('pruneOld')
                ->label('Prune 30+ Days')
                ->icon('heroicon-m-funnel')
                ->color('warning')
                ->requiresConfirmation()
                ->action(function (): void {
                    $deleted = AwrelActivity::pruneOlderThan(30);

                    Notification::make()
                        ->title("Removed {$deleted} log entries older than 30 days.")
                        ->success()
                        ->send();
                }),
            Action::make('clearAll')
                ->label('Clear All')
                ->icon('heroicon-m-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription('This will permanently delete all recorded activity logs.')
                ->action(function (): void {
                    AwrelActivityLog::query()->delete();

                    Notification::make()
                        ->title('All activity logs cleared.')
                        ->success()
                        ->send();
                }),
        ];
    }

    protected function exportCsv(): StreamedResponse
    {
        $filename = 'awrel-activity-logs-'.now()->format('Y-m-d_His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['ID', 'Event', 'Description', 'User', 'IP Address', 'Created At']);

            AwrelActivityLog::query()
                ->latest('created_at')
                ->chunk(200, function ($logs) use ($handle): void {
                    foreach ($logs as $log) {
                        fputcsv($handle, [
                            $log->id,
                            $log->event,
                            $log->description,
                            $log->user_name ?? 'System',
                            $log->ip_address ?? '',
                            $log->created_at?->toDateTimeString() ?? '',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
