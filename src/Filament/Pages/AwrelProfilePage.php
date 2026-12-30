<?php

namespace Khoirulaksara\Awrel\Filament\Pages;

use Filament\Actions\Action;
use Filament\Auth\Pages\EditProfile;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema as DbSchema;
use Illuminate\Validation\Rules\Password;
use Khoirulaksara\Awrel\Helpers\AwrelActivity;
use Khoirulaksara\Awrel\Helpers\ShieldBridge;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Helpers\UserPreferences;
use Khoirulaksara\Awrel\Models\AwrelActivityLog;

class AwrelProfilePage extends EditProfile
{
    protected string $view = 'awrel::filament.pages.profile-page';

    public static function isSimple(): bool
    {
        return false;
    }

    public static function getLabel(): string
    {
        return 'My Profile';
    }

    public function getTitle(): string
    {
        return 'My Profile';
    }

    public function getSubheading(): ?string
    {
        return 'Manage your account details, password, security activity, and personal workspace preferences.';
    }

    public function mount(): void
    {
        $user = $this->getUser();
        $userId = (int) $user->getAuthIdentifier();
        $prefs = UserPreferences::all($userId);

        $this->form->fill([
            'name' => $user->name ?? '',
            'email' => $user->email ?? '',
            'avatar_path' => $prefs['avatar_path'] ?? null,
            'job_title' => $prefs['job_title'] ?? null,
            'phone' => $prefs['phone'] ?? null,
            'bio' => $prefs['bio'] ?? null,
            'density' => $prefs['density'] ?? ThemeSettings::get('density', 'comfortable'),
            'topbar_style' => $prefs['topbar_style'] ?? ThemeSettings::get('topbar_style', 'glass'),
            'card_style' => $prefs['card_style'] ?? ThemeSettings::get('card_style', 'elevated'),
            'sidebar_position' => $prefs['sidebar_position'] ?? ThemeSettings::get('sidebar_position', 'left'),
            'sidebar_active_style' => $prefs['sidebar_active_style'] ?? ThemeSettings::get('sidebar_active_style', 'left-bar'),
            'table_striped_rows' => (bool) ($prefs['table_striped_rows'] ?? ThemeSettings::get('table_striped_rows', false)),
            'ambient_gradient' => (bool) ($prefs['ambient_gradient'] ?? ThemeSettings::get('ambient_gradient', true)),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $tabs = [
            Tab::make('Account')
                ->icon('heroicon-m-user-circle')
                ->columns(2)
                ->schema([
                    FileUpload::make('avatar_path')
                        ->label('Profile Photo')
                        ->directory('awrel/avatars')
                        ->disk('public')
                        ->image()
                        ->avatar()
                        ->maxSize(1024)
                        ->columnSpanFull(),
                    TextInput::make('name')
                        ->label('Full Name')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('email')
                        ->label('Email Address')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->unique($this->getUser()::class, 'email', ignorable: $this->getUser()),
                    TextInput::make('job_title')
                        ->label('Job Title / Role Label')
                        ->placeholder('e.g. Product Manager')
                        ->maxLength(100),
                    TextInput::make('phone')
                        ->label('Phone Number')
                        ->tel()
                        ->placeholder('+62 812-0000-0000')
                        ->maxLength(40),
                    Textarea::make('bio')
                        ->label('Short Bio')
                        ->rows(3)
                        ->maxLength(300)
                        ->placeholder('Tell your team a bit about yourself.')
                        ->columnSpanFull(),
                ]),
            Tab::make('Security')
                ->icon('heroicon-m-shield-check')
                ->columns(2)
                ->schema([
                    TextInput::make('current_password')
                        ->label('Current Password')
                        ->password()
                        ->revealable()
                        ->currentPassword()
                        ->requiredWith('new_password')
                        ->columnSpanFull(),
                    TextInput::make('new_password')
                        ->label('New Password')
                        ->password()
                        ->revealable()
                        ->rule(Password::default())
                        ->same('new_password_confirmation')
                        ->dehydrated(fn (?string $state): bool => filled($state)),
                    TextInput::make('new_password_confirmation')
                        ->label('Confirm New Password')
                        ->password()
                        ->revealable()
                        ->requiredWith('new_password')
                        ->dehydrated(false),
                ]),
        ];

        if (ThemeSettings::isPerUserPreferencesEnabled()) {
            $tabs[] = Tab::make('My Workspace')
                ->icon('heroicon-m-adjustments-horizontal')
                ->schema([
                    Section::make('Surface & Layout')
                        ->description('Personal overrides that apply only to your account.')
                        ->columns(2)
                        ->compact()
                        ->schema([
                            ToggleButtons::make('density')
                                ->label('UI Density')
                                ->options([
                                    'compact' => 'Compact',
                                    'comfortable' => 'Default',
                                    'spacious' => 'Spacious',
                                ])
                                ->inline()
                                ->grouped(),
                            ToggleButtons::make('topbar_style')
                                ->label('Topbar Style')
                                ->options([
                                    'glass' => 'Glass',
                                    'solid' => 'Solid',
                                    'minimal' => 'Minimal',
                                ])
                                ->inline()
                                ->grouped(),
                            ToggleButtons::make('card_style')
                                ->label('Card Surface')
                                ->options([
                                    'elevated' => 'Elevated',
                                    'bordered' => 'Bordered',
                                    'glass' => 'Glass',
                                ])
                                ->inline()
                                ->grouped(),
                            ToggleButtons::make('sidebar_active_style')
                                ->label('Sidebar Indicator')
                                ->options([
                                    'left-bar' => 'Left Bar',
                                    'soft-glow' => 'Soft Glow',
                                    'pill' => 'Pill',
                                ])
                                ->inline()
                                ->grouped(),
                            ToggleButtons::make('sidebar_position')
                                ->label('Sidebar Position')
                                ->options([
                                    'left' => 'Left',
                                    'right' => 'Right',
                                ])
                                ->inline()
                                ->grouped(),
                        ]),
                    Section::make('Display Options')
                        ->columns(2)
                        ->compact()
                        ->schema([
                            Toggle::make('table_striped_rows')
                                ->label('Striped Table Rows')
                                ->helperText('Alternate subtle row shading in data tables.'),
                            Toggle::make('ambient_gradient')
                                ->label('Top Ambient Glow')
                                ->helperText('Subtle primary tint at the top of the panel.'),
                        ]),
                ]);
        }

        return $schema
            ->inlineLabel(false)
            ->statePath('data')
            ->components([
                Tabs::make('ProfileTabs')
                    ->persistTabInQueryString()
                    ->tabs($tabs)
                    ->columnSpanFull(),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $user = $this->getUser();
        $userId = (int) $user->getAuthIdentifier();

        $userUpdates = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        $passwordChanged = false;
        if (! empty($data['new_password'])) {
            $userUpdates['password'] = Hash::make((string) $data['new_password']);
            $passwordChanged = true;
        }

        $user->update($userUpdates);

        if ($passwordChanged) {
            if (request()->hasSession()) {
                request()->session()->put([
                    'password_hash_'.Filament::getAuthGuard() => $user->getAuthPassword(),
                ]);
            }
            AwrelActivity::log('auth.password_updated', 'Updated account password.');
        }

        $prefPayload = [
            'avatar_path' => $data['avatar_path'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'phone' => $data['phone'] ?? null,
            'bio' => $data['bio'] ?? null,
        ];

        if (ThemeSettings::isPerUserPreferencesEnabled()) {
            foreach (UserPreferences::ALLOWED_KEYS as $key) {
                if (array_key_exists($key, $data)) {
                    $prefPayload[$key] = $data[$key];
                }
            }
        }

        UserPreferences::save($prefPayload, $userId);
        AwrelActivity::log('profile.updated', 'Updated profile and personal preferences.');

        Notification::make()
            ->title('Profile updated.')
            ->success()
            ->send();

        $this->redirect($this->redirectUrlWithActiveTab(), navigate: false);
    }

    private function redirectUrlWithActiveTab(): string
    {
        $referer = request()->header('Referer');
        $base = static::getUrl();

        if (is_string($referer) && str_contains($referer, $base)) {
            return $referer;
        }

        return $base;
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        $actions = [];

        if (ThemeSettings::isPerUserPreferencesEnabled()) {
            $actions[] = Action::make('resetPreferences')
                ->label('Reset My Preferences')
                ->icon('heroicon-m-arrow-path')
                ->color('gray')
                ->requiresConfirmation()
                ->action(function (): void {
                    $userId = (int) $this->getUser()->getAuthIdentifier();
                    $current = UserPreferences::all($userId);
                    $profileOnly = array_intersect_key($current, array_flip(UserPreferences::PROFILE_KEYS));
                    UserPreferences::reset($userId);
                    if ($profileOnly !== []) {
                        UserPreferences::save($profileOnly, $userId);
                    }

                    Notification::make()
                        ->title('Personal preferences reset to workspace defaults.')
                        ->success()
                        ->send();

                    $this->redirect(static::getUrl(), navigate: false);
                });
        }

        return $actions;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $user = $this->getUser();
        $userId = (int) $user->getAuthIdentifier();
        $recentLogins = [];

        try {
            if (DbSchema::hasTable('awrel_activity_logs')) {
                $recentLogins = AwrelActivityLog::query()
                    ->where('user_id', $userId)
                    ->latest('created_at')
                    ->limit(5)
                    ->get()
                    ->map(fn (AwrelActivityLog $log): array => [
                        'event' => $log->event,
                        'description' => $log->description,
                        'ip' => $log->ip_address ?: '—',
                        'time' => $log->created_at?->diffForHumans() ?? '',
                    ])
                    ->all();
            }
        } catch (\Throwable) {
            $recentLogins = [];
        }

        return [
            'userName' => $user->name ?? 'User',
            'userEmail' => $user->email ?? '',
            'avatarUrl' => UserPreferences::avatarUrl($userId),
            'jobTitle' => UserPreferences::get('job_title', null, $userId),
            'roles' => ShieldBridge::userRoles($user),
            'recentLogins' => $recentLogins,
        ];
    }
}
