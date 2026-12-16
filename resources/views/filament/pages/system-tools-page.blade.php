<x-filament-panels::page>
    @php
        $m = $this->getSystemMetrics();
    @endphp

    <style>
        .awrel-sys-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 0.9rem;
            margin-bottom: 1.5rem;
        }
        .awrel-sys-card {
            padding: 1rem 1.15rem;
            border-radius: var(--awrel-border-radius, 0.85rem);
            border: 1px solid rgba(229, 231, 235, 0.85);
            background: rgba(255, 255, 255, 0.9);
        }
        .dark .awrel-sys-card {
            border-color: rgba(55, 65, 81, 0.7);
            background: rgba(17, 24, 39, 0.78);
        }
        .awrel-sys-label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
        }
        .dark .awrel-sys-label {
            color: #9ca3af;
        }
        .awrel-sys-val {
            margin-top: 0.35rem;
            font-size: 1.1rem;
            font-weight: 700;
            color: #111827;
        }
        .dark .awrel-sys-val {
            color: #f9fafb;
        }
        .awrel-sys-badge-ok { color: #059669; }
        .dark .awrel-sys-badge-ok { color: #34d399; }
        .awrel-sys-badge-warn { color: #d97706; }
        .dark .awrel-sys-badge-warn { color: #fbbf24; }
        .awrel-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 0.9rem;
        }
        .awrel-action-tile {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 0.85rem;
            padding: 1.1rem 1.2rem;
            border-radius: var(--awrel-border-radius, 0.85rem);
            border: 1px solid rgba(229, 231, 235, 0.85);
            background: rgba(255, 255, 255, 0.9);
        }
        .dark .awrel-action-tile {
            border-color: rgba(55, 65, 81, 0.7);
            background: rgba(17, 24, 39, 0.78);
        }
        .awrel-action-tile h3 {
            margin: 0;
            font-size: 0.92rem;
            font-weight: 600;
            color: #111827;
        }
        .dark .awrel-action-tile h3 {
            color: #f9fafb;
        }
        .awrel-action-tile p {
            margin: 0.25rem 0 0;
            font-size: 0.78rem;
            color: #6b7280;
            line-height: 1.4;
        }
        .dark .awrel-action-tile p {
            color: #9ca3af;
        }
    </style>

    <div class="awrel-sys-grid">
        <div class="awrel-sys-card">
            <div class="awrel-sys-label">PHP / Laravel</div>
            <div class="awrel-sys-val">{{ $m['php_version'] }} · v{{ $m['laravel_version'] }}</div>
        </div>
        <div class="awrel-sys-card">
            <div class="awrel-sys-label">Environment & Debug</div>
            <div class="awrel-sys-val">
                {{ strtoupper($m['environment']) }}
                <span class="{{ $m['debug_mode'] ? 'awrel-sys-badge-warn' : 'awrel-sys-badge-ok' }}">
                    ({{ $m['debug_mode'] ? 'DEBUG ON' : 'DEBUG OFF' }})
                </span>
            </div>
        </div>
        <div class="awrel-sys-card">
            <div class="awrel-sys-label">Drivers (DB / Cache / Queue)</div>
            <div class="awrel-sys-val">{{ $m['db_connection'] }} · {{ $m['cache_driver'] }} · {{ $m['queue_driver'] }}</div>
        </div>
        <div class="awrel-sys-card">
            <div class="awrel-sys-label">Disk Free / Memory</div>
            <div class="awrel-sys-val">{{ $m['disk_free'] }} · {{ $m['memory_usage'] }}</div>
        </div>
        <div class="awrel-sys-card">
            <div class="awrel-sys-label">Storage Symlink</div>
            <div class="awrel-sys-val {{ $m['storage_linked'] ? 'awrel-sys-badge-ok' : 'awrel-sys-badge-warn' }}">
                {{ $m['storage_linked'] ? 'Connected' : 'Missing' }}
            </div>
        </div>
        <div class="awrel-sys-card">
            <div class="awrel-sys-label">Timezone</div>
            <div class="awrel-sys-val">{{ $m['timezone'] }}</div>
        </div>
    </div>

    <div class="awrel-actions-grid">
        <div class="awrel-action-tile">
            <div>
                <h3>Clear All Caches</h3>
                <p>Runs <code>optimize:clear</code> to flush config, routes, compiled views, and events.</p>
            </div>
            <div>
                <x-filament::button wire:click="runArtisanAction('optimize_clear')" color="primary" size="sm">
                    Run optimize:clear
                </x-filament::button>
            </div>
        </div>

        <div class="awrel-action-tile">
            <div>
                <h3>Optimize Application</h3>
                <p>Runs <code>optimize</code> to cache config, routes, and views for faster responses.</p>
            </div>
            <div>
                <x-filament::button wire:click="runArtisanAction('optimize')" color="success" size="sm">
                    Run optimize
                </x-filament::button>
            </div>
        </div>

        <div class="awrel-action-tile">
            <div>
                <h3>Clear Application Cache</h3>
                <p>Runs <code>cache:clear</code> to flush all entries in the default cache store.</p>
            </div>
            <div>
                <x-filament::button wire:click="runArtisanAction('cache_clear')" color="gray" size="sm">
                    Run cache:clear
                </x-filament::button>
            </div>
        </div>

        <div class="awrel-action-tile">
            <div>
                <h3>Clear Compiled Views</h3>
                <p>Runs <code>view:clear</code> to force fresh compilation of all Blade templates.</p>
            </div>
            <div>
                <x-filament::button wire:click="runArtisanAction('view_clear')" color="gray" size="sm">
                    Run view:clear
                </x-filament::button>
            </div>
        </div>

        <div class="awrel-action-tile">
            <div>
                <h3>Flush Awrel Theme Cache</h3>
                <p>Clears the cached Awrel settings record so database values reload immediately.</p>
            </div>
            <div>
                <x-filament::button wire:click="runArtisanAction('flush_awrel')" color="gray" size="sm">
                    Flush Theme Cache
                </x-filament::button>
            </div>
        </div>

        @if (! $m['storage_linked'])
            <div class="awrel-action-tile">
                <div>
                    <h3>Create Storage Link</h3>
                    <p>Links <code>public/storage</code> to <code>storage/app/public</code> for uploaded logos & favicons.</p>
                </div>
                <div>
                    <x-filament::button wire:click="runArtisanAction('storage_link')" color="warning" size="sm">
                        Run storage:link
                    </x-filament::button>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
