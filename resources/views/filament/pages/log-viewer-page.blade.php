<x-filament-panels::page>
    @php
        $files = $this->getAvailableLogFiles();
        $entries = $this->getLogEntries();
        $fileSize = $this->getSelectedFileSize();
    @endphp

    <style>
        .awrel-log-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
            padding: 0.9rem 1.1rem;
            margin-bottom: 1rem;
            border-radius: var(--awrel-border-radius, 0.85rem);
            border: 1px solid rgba(229, 231, 235, 0.85);
            background: rgba(255, 255, 255, 0.9);
        }
        .dark .awrel-log-toolbar {
            border-color: rgba(55, 65, 81, 0.7);
            background: rgba(17, 24, 39, 0.78);
        }
        .awrel-log-select,
        .awrel-log-search {
            padding: 0.45rem 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid rgba(209, 213, 219, 0.9);
            background: #ffffff;
            color: #111827;
            font-size: 0.82rem;
        }
        .dark .awrel-log-select,
        .dark .awrel-log-search {
            border-color: rgba(75, 85, 99, 0.7);
            background: rgba(31, 41, 55, 0.85);
            color: #f9fafb;
        }
        .awrel-log-search {
            flex: 1;
            min-width: 200px;
        }
        .awrel-log-meta {
            font-size: 0.76rem;
            color: #6b7280;
            margin-left: auto;
        }
        .dark .awrel-log-meta {
            color: #9ca3af;
        }
        .awrel-log-list {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }
        .awrel-log-item {
            border-radius: 0.7rem;
            border: 1px solid rgba(229, 231, 235, 0.85);
            background: rgba(255, 255, 255, 0.92);
            padding: 0.75rem 1rem;
        }
        .dark .awrel-log-item {
            border-color: rgba(55, 65, 81, 0.7);
            background: rgba(17, 24, 39, 0.8);
        }
        .awrel-log-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 0.35rem;
        }
        .awrel-log-badge {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 0.14rem 0.5rem;
            border-radius: 9999px;
            letter-spacing: 0.04em;
        }
        .awrel-lvl-ERROR,
        .awrel-lvl-CRITICAL,
        .awrel-lvl-ALERT,
        .awrel-lvl-EMERGENCY {
            background: rgba(239, 68, 68, 0.16);
            color: #dc2626;
        }
        .dark .awrel-lvl-ERROR,
        .dark .awrel-lvl-CRITICAL,
        .dark .awrel-lvl-ALERT,
        .dark .awrel-lvl-EMERGENCY {
            color: #f87171;
        }
        .awrel-lvl-WARNING {
            background: rgba(245, 158, 11, 0.16);
            color: #b45309;
        }
        .dark .awrel-lvl-WARNING {
            color: #fbbf24;
        }
        .awrel-lvl-INFO,
        .awrel-lvl-NOTICE {
            background: rgba(59, 130, 246, 0.16);
            color: #1d4ed8;
        }
        .dark .awrel-lvl-INFO,
        .dark .awrel-lvl-NOTICE {
            color: #60a5fa;
        }
        .awrel-lvl-DEBUG {
            background: rgba(107, 114, 128, 0.16);
            color: #4b5563;
        }
        .dark .awrel-lvl-DEBUG {
            color: #9ca3af;
        }
        .awrel-log-time {
            font-size: 0.74rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            color: #6b7280;
        }
        .awrel-log-msg {
            font-size: 0.83rem;
            font-weight: 500;
            word-break: break-word;
            color: #111827;
        }
        .dark .awrel-log-msg {
            color: #f3f4f6;
        }
        .awrel-log-trace {
            margin-top: 0.5rem;
        }
        .awrel-log-trace summary {
            font-size: 0.74rem;
            font-weight: 600;
            cursor: pointer;
            color: var(--color-primary-600, #4f46e5);
        }
        .awrel-log-trace pre {
            margin: 0.5rem 0 0;
            padding: 0.75rem;
            border-radius: 0.5rem;
            background: #0f172a;
            color: #e2e8f0;
            font-size: 0.73rem;
            line-height: 1.45;
            overflow-x: auto;
            max-height: 320px;
        }
        .awrel-log-empty {
            text-align: center;
            padding: 2.5rem 1rem;
            color: #6b7280;
            font-size: 0.88rem;
        }
    </style>

    <div class="awrel-log-toolbar">
        <select wire:model.live="selectedFile" class="awrel-log-select" aria-label="Select log file">
            @forelse ($files as $file)
                <option value="{{ $file }}">{{ $file }}</option>
            @empty
                <option value="laravel.log">No log files found</option>
            @endforelse
        </select>

        <select wire:model.live="levelFilter" class="awrel-log-select" aria-label="Filter by level">
            <option value="ALL">All Levels</option>
            <option value="ERROR">ERROR</option>
            <option value="CRITICAL">CRITICAL</option>
            <option value="WARNING">WARNING</option>
            <option value="INFO">INFO</option>
            <option value="DEBUG">DEBUG</option>
        </select>

        <input
            type="search"
            wire:model.live.debounce.300ms="search"
            placeholder="Search log message or stack trace..."
            class="awrel-log-search"
        />

        <span class="awrel-log-meta">
            {{ count($entries) }} entries · {{ $fileSize }}
        </span>
    </div>

    <div class="awrel-log-list">
        @forelse ($entries as $entry)
            <article class="awrel-log-item">
                <div class="awrel-log-top">
                    <span class="awrel-log-badge awrel-lvl-{{ $entry['level'] }}">{{ $entry['level'] }}</span>
                    <span class="awrel-log-time">{{ $entry['timestamp'] }} · {{ $entry['env'] }}</span>
                </div>
                <div class="awrel-log-msg">{{ $entry['message'] }}</div>
                @if ($entry['trace'] !== '')
                    <details class="awrel-log-trace">
                        <summary>View stack trace</summary>
                        <pre>{{ $entry['trace'] }}</pre>
                    </details>
                @endif
            </article>
        @empty
            <div class="awrel-log-empty">
                No matching log entries found in <strong>{{ $selectedFile }}</strong>.
            </div>
        @endforelse
    </div>
</x-filament-panels::page>
