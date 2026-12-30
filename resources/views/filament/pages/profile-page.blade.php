@php
    use Khoirulaksara\Awrel\Services\PhosphorIcons;
@endphp

<x-filament-panels::page>
    <div class="awrel-profile-shell">
        <div class="awrel-profile-header">
            <div class="awrel-profile-identity">
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="{{ $userName }}" class="awrel-profile-avatar-img awrel-profile-avatar-lg" />
                @else
                    <div class="awrel-w-avatar awrel-profile-avatar-lg" aria-hidden="true">
                        {{ strtoupper(mb_substr($userName, 0, 1)) }}
                    </div>
                @endif

                <div class="awrel-profile-meta">
                    <div class="awrel-profile-name-row">
                        <h2 class="awrel-w-title">{{ $userName }}</h2>
                        @if (count($roles) > 0)
                            <div class="awrel-profile-roles">
                                @foreach ($roles as $role)
                                    <span class="awrel-w-event-badge">
                                        {!! PhosphorIcons::svg('shield-check', 'awrel-ph-icon-xs') !!}
                                        <span>{{ $role }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <p class="awrel-w-subtitle">
                        {{ $userEmail }}@if ($jobTitle), {{ $jobTitle }}@endif
                    </p>
                </div>
            </div>
        </div>

        <form wire:submit="save" class="awrel-profile-form">
            {{ $this->form }}

            <div class="awrel-profile-actions">
                <x-filament::button type="submit">
                    Save changes
                </x-filament::button>
            </div>
        </form>

        @if (count($recentLogins) > 0)
            <div class="awrel-w-card">
                <div class="awrel-w-card-header">
                    <div class="awrel-w-card-heading-wrap">
                        <span class="awrel-w-header-icon">{!! PhosphorIcons::svg('shield-check', 'awrel-ph-icon-md') !!}</span>
                        <h3 class="awrel-w-card-title">Account activity</h3>
                    </div>
                </div>
                <ul class="awrel-w-activity-list">
                    @foreach ($recentLogins as $item)
                        <li class="awrel-w-activity-item">
                            <div class="awrel-w-activity-main">
                                <span class="awrel-w-event-badge">{{ $item['event'] }}</span>
                                <span class="awrel-w-activity-desc">{{ $item['description'] }}</span>
                            </div>
                            <span class="awrel-w-activity-time">{{ $item['ip'] }} &nbsp; {{ $item['time'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</x-filament-panels::page>
