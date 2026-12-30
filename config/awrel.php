<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Interactive Features & Micro-interactions
    |--------------------------------------------------------------------------
    */
    'favicon_spinner' => env('AWREL_FAVICON_SPINNER', false),
    'sticky_table_actions' => env('AWREL_STICKY_TABLE_ACTIONS', false),
    'spa_mode' => env('AWREL_SPA_MODE', false),
    'spa_prefetch' => env('AWREL_SPA_PREFETCH', false),
    'page_transition' => env('AWREL_PAGE_TRANSITION', true),
    'button_submit_loading' => env('AWREL_BUTTON_SUBMIT_LOADING', true),
    'unsaved_changes_guard' => env('AWREL_UNSAVED_CHANGES_GUARD', true),
    'zen_mode' => env('AWREL_ZEN_MODE', true),
    'keyboard_shortcuts' => env('AWREL_KEYBOARD_SHORTCUTS', true),
    'quick_theme_switcher' => env('AWREL_QUICK_THEME_SWITCHER', true),
    'scroll_to_top' => env('AWREL_SCROLL_TO_TOP', true),
    'offline_banner' => env('AWREL_OFFLINE_BANNER', true),
    'toast_countdown' => env('AWREL_TOAST_COUNTDOWN', true),
    'environment_badge' => env('AWREL_ENVIRONMENT_BADGE', true),
    'table_striped_rows' => env('AWREL_TABLE_STRIPED_ROWS', false),
    'table_hover_highlight' => env('AWREL_TABLE_HOVER_HIGHLIGHT', true),
    'click_to_copy_feedback' => env('AWREL_CLICK_TO_COPY_FEEDBACK', true),
    'floating_customizer' => env('AWREL_FLOATING_CUSTOMIZER', true),
    'command_palette' => env('AWREL_COMMAND_PALETTE', true),
    'ambient_gradient' => env('AWREL_AMBIENT_GRADIENT', true),
    'saved_table_views' => env('AWREL_SAVED_TABLE_VIEWS', true),
    'pinned_favorites' => env('AWREL_PINNED_FAVORITES', true),
    'per_user_preferences' => env('AWREL_PER_USER_PREFERENCES', true),
    'multi_tenant' => env('AWREL_MULTI_TENANT', true),
    'dashboard_widgets' => env('AWREL_DASHBOARD_WIDGETS', true),
    'hide_default_widgets' => env('AWREL_HIDE_DEFAULT_WIDGETS', true),
    'custom_profile_page' => env('AWREL_CUSTOM_PROFILE_PAGE', true),
    'shield_integration' => env('AWREL_SHIELD_INTEGRATION', true),
    'shield_super_admin_role' => env('AWREL_SHIELD_SUPER_ADMIN_ROLE', 'super_admin'),
    'phosphor_icons' => env('AWREL_PHOSPHOR_ICONS', true),

    /*
    |--------------------------------------------------------------------------
    | Appearance & Surfaces
    |--------------------------------------------------------------------------
    */
    'primary_color' => env('AWREL_PRIMARY_COLOR', '#f59e0b'),
    'font_family' => env('AWREL_FONT_FAMILY', 'Plus Jakarta Sans'),
    'border_radius' => env('AWREL_BORDER_RADIUS', 'none'),
    'density' => env('AWREL_DENSITY', 'comfortable'),
    'topbar_style' => env('AWREL_TOPBAR_STYLE', 'glass'),
    'card_style' => env('AWREL_CARD_STYLE', 'elevated'),
    'sidebar_active_style' => env('AWREL_SIDEBAR_ACTIVE_STYLE', 'left-bar'),
    'sidebar_width' => (int) env('AWREL_SIDEBAR_WIDTH', 256),

    /*
    |--------------------------------------------------------------------------
    | Branding, Announcement & Footer
    |--------------------------------------------------------------------------
    */
    'brand_name' => env('AWREL_BRAND_NAME', null),
    'site_tagline' => env('AWREL_SITE_TAGLINE', null),
    'meta_description' => env('AWREL_META_DESCRIPTION', null),
    'support_email' => env('AWREL_SUPPORT_EMAIL', null),
    'contact_phone' => env('AWREL_CONTACT_PHONE', null),
    'logo_path' => null,
    'logo_monochrome_topbar' => env('AWREL_LOGO_MONOCHROME_TOPBAR', false),
    'favicon_path' => null,
    'announcement_enabled' => env('AWREL_ANNOUNCEMENT_ENABLED', false),
    'announcement_text' => env('AWREL_ANNOUNCEMENT_TEXT', null),
    'announcement_color' => env('AWREL_ANNOUNCEMENT_COLOR', 'primary'),
    'announcement_dismissible' => env('AWREL_ANNOUNCEMENT_DISMISSIBLE', true),
    'footer_text' => env('AWREL_FOOTER_TEXT', null),
    'custom_css' => null,

    /*
    |--------------------------------------------------------------------------
    | Login Page
    |--------------------------------------------------------------------------
    */
    'login_layout' => env('AWREL_LOGIN_LAYOUT', 'centered'),
    'login_gradient' => env('AWREL_LOGIN_GRADIENT', 'none'),
    'login_headline' => env('AWREL_LOGIN_HEADLINE', null),
    'login_subtitle' => env('AWREL_LOGIN_SUBTITLE', null),
    'login_support_text' => env('AWREL_LOGIN_SUPPORT_TEXT', null),
    'login_support_url' => env('AWREL_LOGIN_SUPPORT_URL', null),
    'login_background_color' => env('AWREL_LOGIN_BG_COLOR', null),
    'login_background_image' => null,

    /*
    |--------------------------------------------------------------------------
    | Layout Variants
    |--------------------------------------------------------------------------
    */
    'layout_variant' => env('AWREL_LAYOUT_VARIANT', 'sidebar'),
    'boxed_layout' => env('AWREL_BOXED_LAYOUT', false),
    'sidebar_position' => env('AWREL_SIDEBAR_POSITION', 'left'),

    /*
    |--------------------------------------------------------------------------
    | Curated Theme Presets
    |--------------------------------------------------------------------------
    */
    'presets' => [
        'nextjs-minimal' => [
            'label' => 'Next.js Minimal',
            'description' => 'Monochrome slate with Geist font.',
            'primary_color' => '#18181b',
            'font_family' => 'Geist',
            'border_radius' => 'lg',
            'density' => 'compact',
            'topbar_style' => 'minimal',
            'card_style' => 'bordered',
        ],
        'awrel-amber' => [
            'label' => 'Awrel Amber',
            'description' => 'Warm amber with frosted topbar.',
            'primary_color' => '#f59e0b',
            'font_family' => 'Plus Jakarta Sans',
            'border_radius' => '2xl',
            'density' => 'comfortable',
            'topbar_style' => 'glass',
            'card_style' => 'elevated',
        ],
        'midnight-indigo' => [
            'label' => 'Midnight Indigo',
            'description' => 'Indigo accent with Inter font.',
            'primary_color' => '#6366f1',
            'font_family' => 'Inter',
            'border_radius' => 'xl',
            'density' => 'comfortable',
            'topbar_style' => 'glass',
            'card_style' => 'elevated',
        ],
        'emerald-glass' => [
            'label' => 'Emerald Glass',
            'description' => 'Emerald accent with translucent cards.',
            'primary_color' => '#10b981',
            'font_family' => 'Plus Jakarta Sans',
            'border_radius' => '2xl',
            'density' => 'comfortable',
            'topbar_style' => 'glass',
            'card_style' => 'glass',
        ],
        'rose-quartz' => [
            'label' => 'Rose Quartz',
            'description' => 'Rose palette with spacious layout.',
            'primary_color' => '#f43f5e',
            'font_family' => 'Instrument Sans',
            'border_radius' => 'xl',
            'density' => 'spacious',
            'topbar_style' => 'minimal',
            'card_style' => 'elevated',
        ],
        'oceanic-cyan' => [
            'label' => 'Oceanic Cyan',
            'description' => 'Cyan accent with solid topbar.',
            'primary_color' => '#06b6d4',
            'font_family' => 'Plus Jakarta Sans',
            'border_radius' => 'lg',
            'density' => 'comfortable',
            'topbar_style' => 'solid',
            'card_style' => 'bordered',
        ],
        'monochrome-pro' => [
            'label' => 'Monochrome Pro',
            'description' => 'Compact slate for dense tables.',
            'primary_color' => '#475569',
            'font_family' => 'Inter',
            'border_radius' => 'md',
            'density' => 'compact',
            'topbar_style' => 'minimal',
            'card_style' => 'bordered',
        ],
    ],
];
