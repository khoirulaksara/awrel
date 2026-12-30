<?php

namespace Khoirulaksara\Awrel\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\Widget;
use Khoirulaksara\Awrel\Filament\Pages\ThemeSettingsPage;
use Khoirulaksara\Awrel\Helpers\ShieldBridge;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Helpers\UserPreferences;

class AwrelWelcomeWidget extends Widget
{
    protected string $view = 'awrel::filament.widgets.welcome-widget';

    protected static ?int $sort = -3;

    protected int|string|array $columnSpan = 'full';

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
        $user = Filament::auth()->user();
        $name = $user?->name ?? $user?->email ?? 'Admin';
        $email = $user?->email ?? '';
        $initials = collect(preg_split('/\s+/', trim((string) $name)) ?: [])
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'A';

        $hour = (int) now()->format('G');
        $greeting = match (true) {
            $hour < 12 => 'Good morning',
            $hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };

        $settingsUrl = null;
        try {
            $panel = Filament::getCurrentPanel();
            if ($panel && in_array(ThemeSettingsPage::class, $panel->getPages(), true)) {
                $settingsUrl = ThemeSettingsPage::getUrl();
            }
        } catch (\Throwable) {
            $settingsUrl = null;
        }

        $logoutUrl = null;
        try {
            $logoutUrl = Filament::getLogoutUrl();
        } catch (\Throwable) {
            $logoutUrl = null;
        }

        $userId = $user?->getAuthIdentifier() ? (int) $user->getAuthIdentifier() : null;

        return [
            'greeting' => $greeting,
            'name' => $name,
            'email' => $email,
            'initials' => $initials,
            'avatarUrl' => $userId ? UserPreferences::avatarUrl($userId) : null,
            'tagline' => ThemeSettings::siteTagline() ?? ThemeSettings::brandName() ?? config('app.name'),
            'dateLabel' => now()->translatedFormat('l, d M Y'),
            'settingsUrl' => $settingsUrl,
            'logoutUrl' => $logoutUrl,
            'tenantName' => Filament::getTenant()?->name ?? null,
        ];
    }
}
