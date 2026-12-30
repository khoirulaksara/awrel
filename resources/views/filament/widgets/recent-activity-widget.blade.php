@php
    use Khoirulaksara\Awrel\Services\PhosphorIcons;
@endphp

<x-filament-widgets::widget class="awrel-w-stretch">
    <div class="awrel-w-card">
        <div class="awrel-w-card-header">
            <div class="awrel-w-card-heading-wrap">
                <span class="awrel-w-header-icon">{!! PhosphorIcons::svg('clock', 'awrel-ph-icon-md') !!}</span>
                <h3 class="awrel-w-card-title">Recent activity</h3>
            </div>
            @if ($activityUrl)
                <a href="{{ $activityUrl }}" wire:navigate class="awrel-w-view-all">
                    View all
                </a>
            @endif
        </div>

        @if (count($entries) > 0)
            <ul class="awrel-w-activity-list">
                @foreach ($entries as $entry)
                    <li class="awrel-w-activity-item">
                        <div class="awrel-w-activity-main">
                            <span class="awrel-w-event-badge">{{ $entry['event'] }}</span>
                            <span class="awrel-w-activity-desc" title="{{ $entry['description'] }}">{{ $entry['description'] }}</span>
                        </div>
                        <span class="awrel-w-activity-time">{{ $entry['time'] }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="awrel-w-empty">No activity recorded yet.</p>
        @endif
    </div>
</x-filament-widgets::widget>
