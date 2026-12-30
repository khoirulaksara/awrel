<?php

namespace Khoirulaksara\Awrel\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Khoirulaksara\Awrel\Helpers\AwrelActivity;
use Khoirulaksara\Awrel\Helpers\ThemeSettings;
use Livewire\Attributes\On;

class ThemeSettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'awrel::filament.pages.theme-settings-page';

    protected static ?string $title = 'Awrel Theme Settings';

    protected ?string $heading = 'Awrel Theme Settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-adjustments-horizontal';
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
                        ->columns(2)
                        ->schema([
                            Toggle::make('favicon_spinner')
                                ->label('Favicon Spinner')
                                ->helperText('Show spinner in browser tab while loading.'),
                            Toggle::make('sticky_table_actions')
                                ->label('Sticky Table Actions')
                                ->helperText('Keep table actions column pinned on horizontal scroll.'),
                            Toggle::make('quick_theme_switcher')
                                ->label('Topbar Theme Toggle')
                                ->helperText('Show dark/light toggle button in topbar.')
                                ->default(true),
                            Toggle::make('page_transition')
                                ->label('Page Transition')
                                ->helperText('Subtle fade when switching pages.')
                                ->default(true),
                            Toggle::make('button_submit_loading')
                                ->label('Button Loading Spinner')
                                ->helperText('Show spinner on buttons during Livewire requests.')
                                ->default(true),
                            Toggle::make('unsaved_changes_guard')
                                ->label('Unsaved Changes Warning')
                                ->helperText('Confirm before leaving a modified form.')
                                ->default(true),
                            Toggle::make('zen_mode')
                                ->label('Zen Mode')
                                ->helperText('Hide sidebar and topbar with Alt+Shift+Z.')
                                ->default(true),
                            Toggle::make('keyboard_shortcuts')
                                ->label('Shortcuts Dialog')
                                ->helperText('Press ? to view available shortcuts.')
                                ->default(true),
                            Toggle::make('scroll_to_top')
                                ->label('Scroll-to-Top Button')
                                ->helperText('Show back-to-top button with scroll progress.')
                                ->default(true),
                            Toggle::make('offline_banner')
                                ->label('Offline Banner')
                                ->helperText('Notify when internet connection drops.')
                                ->default(true),
                            Toggle::make('toast_countdown')
                                ->label('Toast Progress Bar')
                                ->helperText('Show countdown bar inside notifications.')
                                ->default(true),
                            Toggle::make('environment_badge')
                                ->label('Environment Badge')
                                ->helperText('Show LOCAL/STAGING badge outside production.')
                                ->default(true),
                            Toggle::make('table_striped_rows')
                                ->label('Striped Table Rows')
                                ->helperText('Alternate row background color in tables.')
                                ->default(false),
                            Toggle::make('table_hover_highlight')
                                ->label('Table Row Highlight')
                                ->helperText('Highlight table rows on hover.')
                                ->default(true),
                            Toggle::make('click_to_copy_feedback')
                                ->label('Copy Feedback Pill')
                                ->helperText('Show "Copied!" tooltip on copyable cells.')
                                ->default(true),
                            Toggle::make('floating_customizer')
                                ->label('Theme Studio Drawer')
                                ->helperText('Floating theme customizer button on the right edge.')
                                ->default(true),
                            Toggle::make('command_palette')
                                ->label('Command Palette (Ctrl/⌘ + J)')
                                ->helperText('Quick search for pages, presets, and actions.')
                                ->default(true),
                            Toggle::make('ambient_gradient')
                                ->label('Top Ambient Glow')
                                ->helperText('Subtle primary radial tint at top of page.')
                                ->default(true),
                            Toggle::make('saved_table_views')
                                ->label('Saved Table Views')
                                ->helperText('Save filter and sort presets above tables.')
                                ->default(true),
                            Toggle::make('pinned_favorites')
                                ->label('Pinned Favorites & Recent')
                                ->helperText('Star favorite pages and track recent visits.')
                                ->default(true),
                        ]),
                    Tab::make('Appearance')
                        ->icon('heroicon-m-paint-brush')
                        ->columns(2)
                        ->schema([
                            ColorPicker::make('primary_color')
                                ->label('Primary Color')
                                ->hex()
                                ->live()
                                ->helperText('The main accent color used across the admin panel.')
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
                                ->helperText('Base font for the admin panel interface.')
                                ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', font: $state)),
                            Select::make('border_radius')
                                ->label('Border Radius')
                                ->options([
                                    'sm' => 'sm (0.375rem)',
                                    'md' => 'md (0.5rem)',
                                    'lg' => 'lg (0.75rem)',
                                    'xl' => 'xl (1rem)',
                                    '2xl' => '2xl (1.25rem)',
                                ])
                                ->native(false)
                                ->live()
                                ->default('2xl')
                                ->helperText('Controls the rounding of cards, buttons, and panels.')
                                ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', radius: $state)),
                            Select::make('density')
                                ->label('UI Density')
                                ->options([
                                    'compact' => 'Compact — Dense data tables & tight spacing',
                                    'comfortable' => 'Comfortable — Balanced default spacing',
                                    'spacious' => 'Spacious — Generous breathing room',
                                ])
                                ->native(false)
                                ->live()
                                ->default('comfortable')
                                ->helperText('Adjusts padding and rhythm across cards and tables.')
                                ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', density: $state)),
                            Radio::make('topbar_style')
                                ->label('Topbar Style')
                                ->options([
                                    'glass' => 'Glassmorphism (Frosted primary tint)',
                                    'solid' => 'Solid Primary (High contrast)',
                                    'minimal' => 'Minimal (Subtle surface blend)',
                                ])
                                ->inline(false)
                                ->live()
                                ->default('glass')
                                ->helperText('Visual treatment of the top navigation bar.')
                                ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', topbarStyle: $state)),
                            Radio::make('card_style')
                                ->label('Card Surface Style')
                                ->options([
                                    'elevated' => 'Elevated (Soft shadow + subtle tint)',
                                    'bordered' => 'Bordered (Crisp flat border)',
                                    'glass' => 'Glass (Frosted translucent surfaces)',
                                ])
                                ->inline(false)
                                ->live()
                                ->default('elevated')
                                ->helperText('Visual style for sections, stats cards, and tables.')
                                ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', cardStyle: $state)),
                            Select::make('sidebar_active_style')
                                ->label('Sidebar Active Indicator')
                                ->options([
                                    'left-bar' => 'Left Accent Bar (Linear / Vercel style)',
                                    'soft-glow' => 'Soft Gradient Glow',
                                    'pill' => 'Classic Filled Pill',
                                ])
                                ->native(false)
                                ->live()
                                ->default('left-bar')
                                ->helperText('Visual highlight for the active navigation item in the sidebar.')
                                ->afterStateUpdated(fn (?string $state) => $this->dispatch('awrel-preview-updated', sidebarActiveStyle: $state)),
                        ]),
                    Tab::make('Branding')
                        ->icon('heroicon-m-photo')
                        ->columns(2)
                        ->schema([
                            TextInput::make('brand_name')
                                ->label('Brand Name')
                                ->placeholder('e.g. Acme Dashboard')
                                ->helperText('Override the Filament panel brand name (leave empty to use app default).')
                                ->maxLength(100),
                            Toggle::make('logo_monochrome_topbar')
                                ->label('Monochrome White Logo on Colored Topbar')
                                ->helperText('Keep OFF to always preserve your custom logo colors.')
                                ->default(false),
                            FileUpload::make('logo_path')
                                ->label('Logo')
                                ->directory('awrel')
                                ->disk('public')
                                ->image()
                                ->maxSize(1024)
                                ->helperText('Upload your own logo to replace the default brand text.')
                                ->preserveFilenames()
                                ->panelLayout('integrated'),
                            FileUpload::make('favicon_path')
                                ->label('Custom Favicon')
                                ->directory('awrel')
                                ->disk('public')
                                ->image()
                                ->maxSize(512)
                                ->helperText('Upload a custom PNG/SVG/ICO favicon for browser tabs.')
                                ->preserveFilenames()
                                ->panelLayout('integrated'),
                            Toggle::make('announcement_enabled')
                                ->label('Enable Topbar Announcement Banner')
                                ->helperText('Display a system-wide banner above the navigation bar.')
                                ->default(false),
                            Toggle::make('announcement_dismissible')
                                ->label('Dismissible Banner')
                                ->helperText('Allow users to dismiss the banner for their current session.')
                                ->default(true),
                            TextInput::make('announcement_text')
                                ->label('Announcement Message')
                                ->placeholder('e.g. Scheduled maintenance tonight at 23:00 WIB.')
                                ->maxLength(240)
                                ->columnSpan(1),
                            Select::make('announcement_color')
                                ->label('Banner Color')
                                ->options([
                                    'primary' => 'Primary',
                                    'info' => 'Info (Blue)',
                                    'success' => 'Success (Emerald)',
                                    'warning' => 'Warning (Amber)',
                                    'danger' => 'Danger (Red)',
                                ])
                                ->native(false)
                                ->default('primary'),
                            TextInput::make('footer_text')
                                ->label('Footer Text')
                                ->placeholder('© {year} Your Company.')
                                ->helperText('Supports {year} placeholder.')
                                ->columnSpanFull(),
                        ]),
                    Tab::make('Site & SEO')
                        ->icon('heroicon-m-globe-alt')
                        ->columns(2)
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
                                ->label('Default Meta Description')
                                ->rows(3)
                                ->maxLength(320)
                                ->placeholder('Used for SEO meta tags on public pages.')
                                ->columnSpanFull(),
                        ]),
                    Tab::make('Login')
                        ->icon('heroicon-m-lock-closed')
                        ->columns(2)
                        ->schema([
                            Radio::make('login_layout')
                                ->label('Login Page Layout')
                                ->options([
                                    'centered' => 'Centered',
                                    'split' => 'Split',
                                ])
                                ->inline(false)
                                ->default('centered')
                                ->helperText('Choose between a centered or split layout for the login page.'),
                            ColorPicker::make('login_background_color')
                                ->label('Login Background Color')
                                ->hex()
                                ->nullable()
                                ->helperText('Set a background color for the login page.'),
                            FileUpload::make('login_background_image')
                                ->label('Login Background Image')
                                ->directory('awrel/login')
                                ->disk('public')
                                ->image()
                                ->maxSize(2048)
                                ->helperText('Upload a background image for the login page.')
                                ->preserveFilenames()
                                ->panelLayout('integrated')
                                ->columnSpanFull(),
                        ]),
                    Tab::make('Layout')
                        ->icon('heroicon-m-view-columns')
                        ->columns(2)
                        ->schema([
                            Radio::make('layout_variant')
                                ->label('Layout Variant')
                                ->options([
                                    'sidebar' => 'Sidebar',
                                    'horizontal' => 'Horizontal',
                                ])
                                ->inline(false)
                                ->default('sidebar')
                                ->helperText('Choose between a sidebar or horizontal navigation layout.'),
                            Toggle::make('boxed_layout')
                                ->label('Boxed Layout')
                                ->helperText('Apply a boxed layout to the main content area.'),
                            Radio::make('sidebar_position')
                                ->label('Sidebar Position')
                                ->options([
                                    'left' => 'Left',
                                    'right' => 'Right',
                                ])
                                ->inline(false)
                                ->default('left')
                                ->helperText('Set the position of the sidebar (left or right).'),
                            TextInput::make('sidebar_width')
                                ->label('Sidebar Width')
                                ->numeric()
                                ->suffix('px')
                                ->minValue(180)
                                ->maxValue(400)
                                ->default(256)
                                ->live(onBlur: true)
                                ->helperText('Adjust the sidebar width (180px — 400px).')
                                ->afterStateUpdated(fn ($state) => $this->dispatch('awrel-preview-updated', sidebarWidth: (int) $state)),
                        ]),
                    Tab::make('Advanced')
                        ->icon('heroicon-m-code-bracket')
                        ->schema([
                            Textarea::make('custom_css')
                                ->label('Custom CSS')
                                ->rows(10)
                                ->placeholder("/* Example: */\n.fi-header-heading { letter-spacing: -0.025em; }")
                                ->helperText('Inject custom CSS directly into the panel <head> without running a Vite build.')
                                ->extraInputAttributes(['style' => 'font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.82rem;'])
                                ->columnSpanFull(),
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
