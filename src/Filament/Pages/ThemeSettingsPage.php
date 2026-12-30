<?php

namespace Khoirulaksara\Awrel\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Illuminate\Contracts\Support\Htmlable;
use Khoirulaksara\Awrel\Helpers\AwrelActivity;
use Khoirulaksara\Awrel\Helpers\ShieldBridge;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Khoirulaksara\Awrel\Services\PhosphorIcons;
use Livewire\Attributes\On;

class ThemeSettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'awrel::filament.pages.theme-settings-page';

    protected static ?string $title = 'Awrel Theme Settings';

    protected ?string $heading = 'Awrel Theme Settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return ShieldBridge::canAccessPage(static::class);
    }

    public static function getNavigationIcon(): string|Htmlable|null
    {
        return ThemeSettings::isPhosphorIconsEnabled()
            ? PhosphorIcons::svg('sliders', 'fi-icon fi-size-lg')
            : 'heroicon-o-adjustments-horizontal';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Settings';
    }

    public static function getNavigationSort(): ?int
    {
        return 10;
    }

    public function mount(): void
    {
        $this->form->fill(ThemeSettings::all());
    }

    #[On('awrel-studio-saved')]
    public function syncFromStudio(): void
    {
        ThemeSettings::flush();
        $this->form->fill(ThemeSettings::all());
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function getPresets(): array
    {
        return ThemeSettings::presets();
    }

    public function applyPreset(string $presetKey): void
    {
        $preset = ThemeSettings::presets()[$presetKey] ?? null;

        if (! is_array($preset)) {
            return;
        }

        ThemeSettings::applyPreset($presetKey);
        AwrelActivity::log('theme.preset_applied', 'Applied theme preset: '.($preset['label'] ?? $presetKey));

        Notification::make()
            ->title('Preset applied: '.($preset['label'] ?? $presetKey))
            ->body('Theme settings have been updated and saved.')
            ->success()
            ->send();

        $this->redirect($this->redirectUrlWithActiveTab(), navigate: false);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->schema([
            Tabs::make('Theme Settings')
                ->persistTabInQueryString()
                ->tabs([
                    Tab::make('General')
                        ->icon('heroicon-m-cog-6-tooth')
                        ->schema([
                            Section::make('Workspace & Modules')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    Toggle::make('dashboard_widgets')
                                        ->label('Awrel Dashboard Widgets')
                                        ->helperText('Show Welcome, Shortcuts, and Recent Activity on Dashboard.')
                                        ->default(true),
                                    Toggle::make('hide_default_widgets')
                                        ->label('Hide Default Filament Widgets')
                                        ->helperText('Hide Filament Account and Info widgets.')
                                        ->default(true),
                                    Toggle::make('custom_profile_page')
                                        ->label('Custom Profile Page')
                                        ->helperText('Account, Security, and My Workspace tabs in user profile.')
                                        ->default(true),
                                    Toggle::make('per_user_preferences')
                                        ->label('Per-User Preferences')
                                        ->helperText('Let each user override density and surfaces for their own account.')
                                        ->default(true),
                                    Toggle::make('multi_tenant')
                                        ->label('Multi-Tenant Theme Scoping')
                                        ->helperText('Store separate theme settings per tenant when multi-tenancy is active.')
                                        ->default(true),
                                    Toggle::make('phosphor_icons')
                                        ->label('Phosphor Duotone Icons')
                                        ->helperText('Use built-in Phosphor Duotone icons across Filament UI.')
                                        ->default(true),
                                ]),
                            Section::make('Navigation & Productivity')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    Toggle::make('command_palette')
                                        ->label('Command Palette (⌘J)')
                                        ->helperText('Quick search for pages, presets, and actions.')
                                        ->default(true),
                                    Toggle::make('floating_customizer')
                                        ->label('Theme Studio Drawer')
                                        ->helperText('Floating customizer button on the right edge.')
                                        ->default(true),
                                    Toggle::make('pinned_favorites')
                                        ->label('Pinned Favorites')
                                        ->helperText('Star pages and keep a recent history list.')
                                        ->default(true),
                                    Toggle::make('quick_theme_switcher')
                                        ->label('Topbar Theme Toggle')
                                        ->helperText('Light/dark mode button in the topbar.')
                                        ->default(true),
                                    Toggle::make('zen_mode')
                                        ->label('Zen Mode')
                                        ->helperText('Hide sidebar and topbar with Alt+Shift+Z.')
                                        ->default(true),
                                    Toggle::make('keyboard_shortcuts')
                                        ->label('Shortcuts Dialog')
                                        ->helperText('Press ? to list keyboard shortcuts.')
                                        ->default(true),
                                    Toggle::make('environment_badge')
                                        ->label('Environment Badge')
                                        ->helperText('Show LOCAL or STAGING badge outside production.')
                                        ->default(true),
                                ]),
                            Section::make('Tables & Feedback')
                                ->columns(2)
                                ->compact()
                                ->collapsed()
                                ->schema([
                                    Toggle::make('saved_table_views')
                                        ->label('Saved Table Views')
                                        ->helperText('Save filter and sort presets above tables.')
                                        ->default(true),
                                    Toggle::make('sticky_table_actions')
                                        ->label('Sticky Table Actions')
                                        ->helperText('Keep row actions pinned during horizontal scroll.'),
                                    Toggle::make('table_striped_rows')
                                        ->label('Striped Table Rows')
                                        ->helperText('Alternate subtle row shading.')
                                        ->default(false),
                                    Toggle::make('table_hover_highlight')
                                        ->label('Table Row Highlight')
                                        ->helperText('Highlight rows on hover.')
                                        ->default(true),
                                    Toggle::make('click_to_copy_feedback')
                                        ->label('Copy Feedback Pill')
                                        ->helperText('Show confirmation pill on copyable cells.')
                                        ->default(true),
                                    Toggle::make('favicon_spinner')
                                        ->label('Favicon Spinner')
                                        ->helperText('Show loading spinner in browser tab during navigation.'),
                                    Toggle::make('page_transition')
                                        ->label('Page Transition')
                                        ->helperText('Subtle fade between pages.')
                                        ->default(true),
                                    Toggle::make('button_submit_loading')
                                        ->label('Button Loading Spinner')
                                        ->helperText('Show spinner on submit buttons while processing.')
                                        ->default(true),
                                    Toggle::make('unsaved_changes_guard')
                                        ->label('Unsaved Changes Warning')
                                        ->helperText('Confirm before leaving a modified form.')
                                        ->default(true),
                                    Toggle::make('scroll_to_top')
                                        ->label('Scroll-to-Top Button')
                                        ->helperText('Back-to-top button with scroll progress.')
                                        ->default(true),
                                    Toggle::make('offline_banner')
                                        ->label('Offline Banner')
                                        ->helperText('Notify when connection drops.')
                                        ->default(true),
                                    Toggle::make('toast_countdown')
                                        ->label('Toast Progress Bar')
                                        ->helperText('Countdown bar inside toast notifications.')
                                        ->default(true),
                                    Toggle::make('ambient_gradient')
                                        ->label('Top Ambient Glow')
                                        ->helperText('Subtle primary tint at top of page.')
                                        ->default(true),
                                ]),
                            Section::make('Access Control (Filament Shield)')
                                ->columns(2)
                                ->compact()
                                ->collapsed()
                                ->schema([
                                    Toggle::make('shield_integration')
                                        ->label('Filament Shield Integration')
                                        ->helperText('Auto-register Filament Shield when installed and enforce page/widget permissions.')
                                        ->default(true),
                                    TextInput::make('shield_super_admin_role')
                                        ->label('Super Admin Role')
                                        ->placeholder('super_admin')
                                        ->default('super_admin')
                                        ->helperText('Role that bypasses Awrel page and widget permission checks.')
                                        ->maxLength(64),
                                ]),
                        ]),
                    Tab::make('Appearance')
                        ->icon('heroicon-m-paint-brush')
                        ->schema([
                            Section::make('Color & Typography')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    ColorPicker::make('primary_color')
                                        ->label('Primary Color')
                                        ->hex()
                                        ->live()
                                        ->afterStateUpdated(function (?string $state): void {
                                            $this->dispatchColorSync($state);
                                        }),
                                    Select::make('font_family')
                                        ->label('Font Family')
                                        ->options([
                                            'Plus Jakarta Sans' => 'Plus Jakarta Sans',
                                            'Inter' => 'Inter',
                                            'Instrument Sans' => 'Instrument Sans',
                                            'DM Sans' => 'DM Sans',
                                            'Geist' => 'Geist',
                                            'system-ui' => 'system-ui',
                                        ])
                                        ->native(false)
                                        ->live()
                                        ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', font: $state)),
                                    ToggleButtons::make('border_radius')
                                        ->label('Corner Radius')
                                        ->options([
                                            'none' => '0',
                                            'sm' => 'SM',
                                            'md' => 'MD',
                                            'lg' => 'LG',
                                            'xl' => 'XL',
                                            '2xl' => '2XL',
                                        ])
                                        ->inline()
                                        ->grouped()
                                        ->live()
                                        ->default('none')
                                        ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', radius: $state)),
                                    ToggleButtons::make('density')
                                        ->label('UI Density')
                                        ->options([
                                            'compact' => 'Compact',
                                            'comfortable' => 'Default',
                                            'spacious' => 'Spacious',
                                        ])
                                        ->inline()
                                        ->grouped()
                                        ->live()
                                        ->default('comfortable')
                                        ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', density: $state)),
                                ]),
                            Section::make('Surfaces & Navigation')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    ToggleButtons::make('topbar_style')
                                        ->label('Topbar Style')
                                        ->options([
                                            'glass' => 'Glass',
                                            'solid' => 'Solid',
                                            'minimal' => 'Minimal',
                                        ])
                                        ->inline()
                                        ->grouped()
                                        ->live()
                                        ->default('glass')
                                        ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', topbarStyle: $state)),
                                    ToggleButtons::make('card_style')
                                        ->label('Card Surface')
                                        ->options([
                                            'elevated' => 'Elevated',
                                            'bordered' => 'Bordered',
                                            'glass' => 'Glass',
                                        ])
                                        ->inline()
                                        ->grouped()
                                        ->live()
                                        ->default('elevated')
                                        ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', cardStyle: $state)),
                                    ToggleButtons::make('sidebar_active_style')
                                        ->label('Sidebar Indicator')
                                        ->options([
                                            'left-bar' => 'Left Bar',
                                            'soft-glow' => 'Soft Glow',
                                            'pill' => 'Pill',
                                        ])
                                        ->inline()
                                        ->grouped()
                                        ->live()
                                        ->default('left-bar')
                                        ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', sidebarActiveStyle: $state)),
                                ]),
                        ]),
                    Tab::make('Branding')
                        ->icon('heroicon-m-photo')
                        ->schema([
                            Section::make('Identity')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    TextInput::make('brand_name')
                                        ->label('Brand Name')
                                        ->placeholder('Acme Dashboard')
                                        ->maxLength(100),
                                    Toggle::make('logo_monochrome_topbar')
                                        ->label('White Logo on Colored Topbar')
                                        ->helperText('Keep off to preserve custom logo colors.')
                                        ->default(false),
                                    FileUpload::make('logo_path')
                                        ->label('Logo')
                                        ->directory('awrel')
                                        ->disk('public')
                                        ->image()
                                        ->maxSize(1024)
                                        ->preserveFilenames()
                                        ->panelLayout('integrated'),
                                    FileUpload::make('favicon_path')
                                        ->label('Favicon')
                                        ->directory('awrel')
                                        ->disk('public')
                                        ->image()
                                        ->maxSize(512)
                                        ->preserveFilenames()
                                        ->panelLayout('integrated'),
                                ]),
                            Section::make('Announcement & Footer')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    Toggle::make('announcement_enabled')
                                        ->label('Topbar Announcement')
                                        ->default(false),
                                    Toggle::make('announcement_dismissible')
                                        ->label('Dismissible')
                                        ->default(true),
                                    TextInput::make('announcement_text')
                                        ->label('Banner Message')
                                        ->placeholder('Scheduled maintenance tonight at 23:00 WIB.')
                                        ->maxLength(240),
                                    Select::make('announcement_color')
                                        ->label('Banner Color')
                                        ->options([
                                            'primary' => 'Primary',
                                            'info' => 'Info',
                                            'success' => 'Success',
                                            'warning' => 'Warning',
                                            'danger' => 'Danger',
                                        ])
                                        ->native(false)
                                        ->default('primary'),
                                    TextInput::make('footer_text')
                                        ->label('Footer Text')
                                        ->placeholder('© {year} Your Company.')
                                        ->helperText('Supports {year} placeholder.')
                                        ->columnSpanFull(),
                                ]),
                        ]),
                    Tab::make('Site & SEO')
                        ->icon('heroicon-m-globe-alt')
                        ->schema([
                            Section::make('Metadata & Contact')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    TextInput::make('site_tagline')
                                        ->label('Site Tagline')
                                        ->placeholder('Short description of your site')
                                        ->maxLength(160),
                                    TextInput::make('support_email')
                                        ->label('Support Email')
                                        ->email()
                                        ->placeholder('support@example.com')
                                        ->maxLength(120),
                                    TextInput::make('contact_phone')
                                        ->label('Contact Phone')
                                        ->tel()
                                        ->placeholder('+62 812-0000-0000')
                                        ->maxLength(40),
                                    Textarea::make('meta_description')
                                        ->label('Meta Description')
                                        ->rows(3)
                                        ->maxLength(320)
                                        ->placeholder('Default description for SEO meta tags.')
                                        ->columnSpanFull(),
                                ]),
                        ]),
                    Tab::make('Login')
                        ->icon('heroicon-m-lock-closed')
                        ->schema([
                            Section::make('Layout & Backdrop')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    ToggleButtons::make('login_layout')
                                        ->label('Layout')
                                        ->options([
                                            'centered' => 'Centered',
                                            'glass' => 'Glass',
                                            'split' => 'Split',
                                            'minimal' => 'Minimal',
                                        ])
                                        ->inline()
                                        ->grouped()
                                        ->default('centered'),
                                    Select::make('login_gradient')
                                        ->label('Background Gradient')
                                        ->options([
                                            'none' => 'None',
                                            'mesh' => 'Primary Mesh',
                                            'aurora' => 'Aurora Dark',
                                            'midnight' => 'Midnight Slate',
                                            'sunset' => 'Warm Sunset',
                                        ])
                                        ->native(false)
                                        ->default('none'),
                                    ColorPicker::make('login_background_color')
                                        ->label('Background Color')
                                        ->hex()
                                        ->nullable(),
                                    FileUpload::make('login_background_image')
                                        ->label('Background Image')
                                        ->directory('awrel/login')
                                        ->disk('public')
                                        ->image()
                                        ->maxSize(2048)
                                        ->preserveFilenames()
                                        ->panelLayout('integrated'),
                                ]),
                            Section::make('Copy & Help Link')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    TextInput::make('login_headline')
                                        ->label('Headline')
                                        ->placeholder('Welcome back')
                                        ->maxLength(120),
                                    TextInput::make('login_subtitle')
                                        ->label('Subtitle')
                                        ->placeholder('Sign in to your account.')
                                        ->maxLength(200),
                                    TextInput::make('login_support_text')
                                        ->label('Help Link Text')
                                        ->placeholder('Need help? Contact support')
                                        ->maxLength(120),
                                    TextInput::make('login_support_url')
                                        ->label('Help Link URL')
                                        ->placeholder('https://example.com/support')
                                        ->maxLength(240),
                                ]),
                        ]),
                    Tab::make('Layout')
                        ->icon('heroicon-m-view-columns')
                        ->schema([
                            Section::make('Navigation & Width')
                                ->columns(2)
                                ->compact()
                                ->schema([
                                    ToggleButtons::make('layout_variant')
                                        ->label('Navigation')
                                        ->options([
                                            'sidebar' => 'Sidebar',
                                            'horizontal' => 'Topbar',
                                        ])
                                        ->inline()
                                        ->grouped()
                                        ->default('sidebar'),
                                    ToggleButtons::make('sidebar_position')
                                        ->label('Sidebar Position')
                                        ->options([
                                            'left' => 'Left',
                                            'right' => 'Right',
                                        ])
                                        ->inline()
                                        ->grouped()
                                        ->default('left'),
                                    TextInput::make('sidebar_width')
                                        ->label('Sidebar Width')
                                        ->numeric()
                                        ->suffix('px')
                                        ->minValue(180)
                                        ->maxValue(400)
                                        ->default(256)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(fn ($state) => $this->dispatch('awrel-preview-updated', sidebarWidth: (int) $state)),
                                    Toggle::make('boxed_layout')
                                        ->label('Boxed Content')
                                        ->helperText('Center main content within a max-width container.'),
                                ]),
                        ]),
                    Tab::make('Advanced')
                        ->icon('heroicon-m-code-bracket')
                        ->schema([
                            Section::make('Custom CSS')
                                ->compact()
                                ->schema([
                                    Textarea::make('custom_css')
                                        ->hiddenLabel()
                                        ->rows(10)
                                        ->placeholder("/* Example: */\n.fi-header-heading { letter-spacing: -0.02em; }")
                                        ->helperText('Injected directly into <head> without running Vite.')
                                        ->extraInputAttributes(['style' => 'font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.82rem;'])
                                        ->columnSpanFull(),
                                ]),
                        ]),
                ])
                ->columnSpanFull(),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        ThemeSettings::save($data);
        AwrelActivity::log('theme.saved', 'Saved Awrel theme settings.');

        Notification::make()
            ->title('Settings saved.')
            ->success()
            ->send();

        $this->redirect($this->redirectUrlWithActiveTab(), navigate: false);
    }

    private function redirectUrlWithActiveTab(): string
    {
        $referer = request()->header('Referer');

        if (is_string($referer) && str_contains($referer, static::getUrl())) {
            return $referer;
        }

        return static::getUrl();
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportTheme')
                ->label('Export JSON')
                ->icon('heroicon-m-arrow-up-tray')
                ->color('gray')
                ->modalHeading('Export Awrel Theme Configuration')
                ->modalDescription('Copy this JSON snippet to back up or share your theme across environments.')
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Close')
                ->schema([
                    Textarea::make('json')
                        ->label('Theme JSON')
                        ->rows(12)
                        ->readOnly()
                        ->default(fn (): string => ThemeSettings::exportJson()),
                ]),
            Action::make('importTheme')
                ->label('Import JSON')
                ->icon('heroicon-m-arrow-down-tray')
                ->color('gray')
                ->modalHeading('Import Awrel Theme Configuration')
                ->modalDescription('Paste an exported Awrel theme JSON object to apply it immediately.')
                ->schema([
                    Textarea::make('json')
                        ->label('Theme JSON')
                        ->rows(10)
                        ->required()
                        ->placeholder('{"primary_color": "#6366f1", "density": "compact"}'),
                ])
                ->action(function (array $data): void {
                    if (! ThemeSettings::importJson((string) ($data['json'] ?? ''))) {
                        Notification::make()
                            ->title('Invalid theme JSON')
                            ->body('Please provide a valid JSON object containing Awrel settings.')
                            ->danger()
                            ->send();

                        return;
                    }

                    Notification::make()
                        ->title('Theme imported successfully.')
                        ->success()
                        ->send();

                    $this->redirect(static::getUrl(), navigate: false);
                }),
            Action::make('resetDefaults')
                ->label('Reset Defaults')
                ->icon('heroicon-m-arrow-path')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Reset Awrel Theme to Defaults')
                ->modalDescription('This will restore all colors, typography, surfaces, and layout preferences to their default values.')
                ->action(function (): void {
                    ThemeSettings::reset();

                    Notification::make()
                        ->title('Theme reset to defaults.')
                        ->success()
                        ->send();

                    $this->redirect(static::getUrl(), navigate: false);
                }),
        ];
    }

    /**
     * @return array<Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $this->form($schema);
    }

    private function dispatchColorSync(?string $hex): void
    {
        if (! is_string($hex) || $hex === '') {
            return;
        }

        try {
            $shades = Color::hex($hex);
            $this->dispatch('awrel-color-synced', color: $hex, shades: $shades);
        } catch (\Throwable) {
            $this->dispatch('awrel-color-synced', color: $hex, shades: []);
        }
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    private function dispatchLivePreview(array $settings): void
    {
        if (isset($settings['primary_color']) && is_string($settings['primary_color'])) {
            $this->dispatchColorSync($settings['primary_color']);
        }

        $this->dispatch(
            'awrel-preview-updated',
            font: $settings['font_family'] ?? null,
            radius: $settings['border_radius'] ?? null,
            density: $settings['density'] ?? null,
            topbarStyle: $settings['topbar_style'] ?? null,
            cardStyle: $settings['card_style'] ?? null,
            sidebarActiveStyle: $settings['sidebar_active_style'] ?? null,
            sidebarWidth: isset($settings['sidebar_width']) ? (int) $settings['sidebar_width'] : null,
            stickyTableActions: isset($settings['sticky_table_actions']) ? (bool) $settings['sticky_table_actions'] : null,
            faviconSpinner: isset($settings['favicon_spinner']) ? (bool) $settings['favicon_spinner'] : null,
            loadingBar: isset($settings['loading_bar']) ? (bool) $settings['loading_bar'] : null,
            pageTransition: isset($settings['page_transition']) ? (bool) $settings['page_transition'] : null,
            zenMode: isset($settings['zen_mode']) ? (bool) $settings['zen_mode'] : null,
            keyboardShortcuts: isset($settings['keyboard_shortcuts']) ? (bool) $settings['keyboard_shortcuts'] : null,
        );
    }
}
