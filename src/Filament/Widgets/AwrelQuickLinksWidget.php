<?php

namespace Khoirulaksara\Awrel\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;
use Khoirulaksara\Awrel\Helpers\ShieldBridge;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;

class AwrelQuickLinksWidget extends Widget
{
    protected string $view = 'awrel::filament.widgets.quick-links-widget';

    protected static ?int $sort = -2;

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
        $links = [];

        try {
            foreach (Filament::getNavigation() as $group) {
                $groupLabel = $group->getLabel() ?? 'General';
                foreach ($group->getItems() as $item) {
                    $url = $item->getUrl();
                    if (! $url || $item->isActive()) {
                        continue;
                    }
                    $links[] = [
                        'label' => $item->getLabel(),
                        'group' => $groupLabel,
                        'url' => $url,
                    ];
                }
            }
        } catch (\Throwable) {
            $links = [];
        }

        return [
            'links' => array_slice($links, 0, 6),
        ];
    }
}
