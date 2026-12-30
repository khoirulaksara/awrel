<?php

namespace Khoirulaksara\Awrel\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Schema;
use Khoirulaksara\Awrel\Filament\Pages\ActivityLogPage;
use Khoirulaksara\Awrel\Helpers\ShieldBridge;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Models\AwrelActivityLog;

class AwrelRecentActivityWidget extends Widget
{
    protected string $view = 'awrel::filament.widgets.recent-activity-widget';

    protected static ?int $sort = -1;

    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    public static function canView(): bool
    {
        return ThemeSettings::isDashboardWidgetsEnabled()
            && ShieldBridge::canViewWidget(static::class);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $entries = [];

        try {
            if (Schema::hasTable('awrel_activity_logs')) {
                $entries = AwrelActivityLog::query()
                    ->latest('created_at')
                    ->limit(6)
                    ->get()
                    ->map(fn (AwrelActivityLog $log): array => [
                        'event' => $log->event,
                        'description' => $log->description,
                        'user' => $log->user_name ?: 'System',
                        'time' => $log->created_at?->diffForHumans() ?? '',
                    ])
                    ->all();
            }
        } catch (\Throwable) {
            $entries = [];
        }

        $activityUrl = null;
        try {
            $panel = Filament::getCurrentPanel();
            if ($panel && in_array(ActivityLogPage::class, $panel->getPages(), true)) {
                $activityUrl = ActivityLogPage::getUrl();
            }
        } catch (\Throwable) {
            $activityUrl = null;
        }

        return [
            'entries' => $entries,
            'activityUrl' => $activityUrl,
        ];
    }
}
