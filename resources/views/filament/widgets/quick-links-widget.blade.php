@php
    use Khoirulaksara\Awrel\Services\PhosphorIcons;
@endphp

<x-filament-widgets::widget class="awrel-w-stretch">
    <div class="awrel-w-card">
        <div class="awrel-w-card-header">
            <div class="awrel-w-card-heading-wrap">
                <span class="awrel-w-header-icon">{!! PhosphorIcons::svg('command', 'awrel-ph-icon-md') !!}</span>
                <h3 class="awrel-w-card-title">Shortcuts</h3>
            </div>
            <button type="button" class="awrel-w-cmd-chip" data-awrel-open-cmd title="Open command palette">
                ⌘J
            </button>
        </div>

        @if (count($links) > 0)
            <div class="awrel-w-links-grid">
                @foreach ($links as $link)
                    <a href="{{ $link['url'] }}" wire:navigate class="awrel-w-link-tile">
                        <div class="awrel-w-link-copy">
                            <span class="awrel-w-link-label">{{ $link['label'] }}</span>
                            <span class="awrel-w-link-group">{{ $link['group'] }}</span>
                        </div>
                        <span class="awrel-w-link-arrow">
                            {!! PhosphorIcons::svg('arrow-up-right', 'awrel-ph-icon-xs') !!}
                        </span>
                    </a>
                @endforeach
            </div>
        @else
            <p class="awrel-w-empty">No shortcuts available yet.</p>
        @endif
    </div>
</x-filament-widgets::widget>
