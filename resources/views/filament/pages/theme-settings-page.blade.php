<x-filament-panels::page>
    @php
        $presets = $this->getPresets();
        $activeColor = strtolower((string) ($this->data['primary_color'] ?? ''));
    @endphp

    @if (count($presets) > 0)
        <style>
            .awrel-presets-card {
                border-radius: var(--awrel-border-radius, 1rem);
                border: 1px solid rgba(229, 231, 235, 0.9);
                background: rgba(255, 255, 255, 0.85);
                padding: 1.25rem;
                margin-bottom: 1.5rem;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            }
            .dark .awrel-presets-card {
                border-color: rgba(55, 65, 81, 0.7);
                background: rgba(17, 24, 39, 0.75);
            }
            .awrel-presets-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                margin-bottom: 1rem;
            }
            .awrel-presets-title {
                font-size: 0.95rem;
                font-weight: 600;
                margin: 0;
                color: #111827;
            }
            .dark .awrel-presets-title {
                color: #f9fafb;
            }
            .awrel-presets-subtitle {
                font-size: 0.8rem;
                margin: 0.2rem 0 0;
                color: #6b7280;
            }
            .dark .awrel-presets-subtitle {
                color: #9ca3af;
            }
            .awrel-presets-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
                gap: 0.75rem;
            }
            .awrel-preset-btn {
                position: relative;
                display: flex;
                align-items: flex-start;
                gap: 0.75rem;
                width: 100%;
                padding: 0.85rem 0.95rem;
                border-radius: 0.75rem;
                border: 1px solid rgba(209, 213, 219, 0.8);
                background: rgba(255, 255, 255, 0.9);
                text-align: left;
                cursor: pointer;
                transition: transform 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
            }
            .dark .awrel-preset-btn {
                border-color: rgba(75, 85, 99, 0.6);
                background: rgba(31, 41, 55, 0.65);
            }
            .awrel-preset-btn:hover {
                transform: translateY(-2px);
                border-color: var(--awrel-swatch, #f59e0b);
                box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            }
            .awrel-preset-btn.is-active {
                border-color: var(--awrel-swatch, #f59e0b);
                box-shadow: 0 0 0 2px color-mix(in srgb, var(--awrel-swatch, #f59e0b) 30%, transparent);
            }
            .awrel-preset-swatch {
                width: 2rem;
                height: 2rem;
                flex-shrink: 0;
                border-radius: 9999px;
                margin-top: 0.1rem;
                background: var(--awrel-swatch, #f59e0b);
                box-shadow: inset 0 0 0 2px rgba(255, 255, 255, 0.55), 0 2px 6px rgba(0, 0, 0, 0.16);
                display: flex;
                align-items: center;
                justify-content: center;
                color: #ffffff;
            }
            .awrel-preset-meta {
                display: flex;
                flex-direction: column;
                gap: 0.2rem;
                min-width: 0;
            }
            .awrel-preset-name {
                font-size: 0.85rem;
                font-weight: 600;
                line-height: 1.25;
                color: #111827;
            }
            .dark .awrel-preset-name {
                color: #f9fafb;
            }
            .awrel-preset-desc {
                font-size: 0.74rem;
                line-height: 1.35;
                color: #6b7280;
            }
            .dark .awrel-preset-desc {
                color: #9ca3af;
            }
            .awrel-preset-tags {
                display: flex;
                flex-wrap: wrap;
                gap: 0.3rem;
                margin-top: 0.25rem;
            }
            .awrel-preset-tag {
                font-size: 0.65rem;
                font-weight: 500;
                padding: 0.1rem 0.45rem;
                border-radius: 9999px;
                background: rgba(107, 114, 128, 0.12);
                color: #4b5563;
                text-transform: capitalize;
            }
            .dark .awrel-preset-tag {
                background: rgba(156, 163, 175, 0.16);
                color: #d1d5db;
            }
            .awrel-settings-actions {
                margin-top: 1.5rem;
                padding-top: 1.25rem;
                border-top: 1px solid rgba(15, 23, 42, 0.08);
                display: flex;
                align-items: center;
                justify-content: flex-end;
                gap: 0.75rem;
            }
            .dark .awrel-settings-actions {
                border-top-color: rgba(255, 255, 255, 0.08);
            }
        </style>

        <section class="awrel-presets-card">
            <div class="awrel-presets-header">
                <div>
                    <h2 class="awrel-presets-title">Presets</h2>
                    <p class="awrel-presets-subtitle">Apply a preset to update colors, font, and layout.</p>
                </div>
            </div>

            <div class="awrel-presets-grid">
                @foreach ($presets as $key => $preset)
                    @php
                        $swatch = $preset['primary_color'] ?? '#f59e0b';
                        $isActive = strtolower($swatch) === $activeColor;
                    @endphp
                    <button
                        type="button"
                        wire:click="applyPreset('{{ $key }}')"
                        class="awrel-preset-btn {{ $isActive ? 'is-active' : '' }}"
                        style="--awrel-swatch: {{ $swatch }};"
                    >
                        <span class="awrel-preset-swatch">
                            @if ($isActive)
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </span>
                        <span class="awrel-preset-meta">
                            <span class="awrel-preset-name">{{ $preset['label'] ?? $key }}</span>
                            <span class="awrel-preset-desc">{{ $preset['description'] ?? '' }}</span>
                            <span class="awrel-preset-tags">
                                @if (! empty($preset['topbar_style']))
                                    <span class="awrel-preset-tag">{{ $preset['topbar_style'] }}</span>
                                @endif
                                @if (! empty($preset['density']))
                                    <span class="awrel-preset-tag">{{ $preset['density'] }}</span>
                                @endif
                            </span>
                        </span>
                    </button>
                @endforeach
            </div>
        </section>
    @endif

    <form wire:submit="save" data-awrel-ignore-dirty>
        {{ $this->form }}

        <div class="awrel-settings-actions">
            <x-filament::button type="submit" color="primary" size="lg">
                Save changes
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
