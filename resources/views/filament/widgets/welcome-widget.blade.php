@php
    use Khoirulaksara\Awrel\Services\PhosphorIcons;
@endphp

<x-filament-widgets::widget>
    <div class="awrel-w-welcome">
        <div class="awrel-w-welcome-left">
            @if (! empty($avatarUrl))
                <img src="{{ $avatarUrl }}" alt="{{ $name }}" class="awrel-profile-avatar-img" />
            @else
                <div class="awrel-w-avatar" aria-hidden="true">{{ $initials }}</div>
            @endif

            <div class="awrel-w-welcome-text">
                <div class="awrel-w-title-row">
                    <h2 class="awrel-w-title">{{ $greeting }}, {{ $name }}</h2>
                    @if ($tenantName)
                        <span class="awrel-w-tenant-pill">{{ $tenantName }}</span>
                    @endif
                </div>
                <p class="awrel-w-subtitle">{{ $email ?: $tagline }}</p>
            </div>
        </div>

        <div class="awrel-w-welcome-right">
            <span class="awrel-w-date">{{ $dateLabel }}</span>
            <div class="awrel-w-welcome-actions">
                @if ($settingsUrl)
                    <a href="{{ $settingsUrl }}" wire:navigate class="awrel-w-btn awrel-w-btn-secondary">
                        {!! PhosphorIcons::svg('sliders', 'awrel-ph-icon-sm') !!}
                        <span>Settings</span>
                    </a>
                @endif
                @if ($logoutUrl)
                    <form method="POST" action="{{ $logoutUrl }}">
                        @csrf
                        <button type="submit" class="awrel-w-btn awrel-w-btn-ghost">
                            {!! PhosphorIcons::svg('sign-out', 'awrel-ph-icon-sm') !!}
                            <span>Sign out</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
