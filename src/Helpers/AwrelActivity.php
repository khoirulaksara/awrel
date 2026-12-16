<?php

namespace Khoirulaksara\Awrel\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Khoirulaksara\Awrel\Models\AwrelActivityLog;

/**
 * Lightweight audit/activity logger for Awrel & host applications.
 *
 * Usage anywhere in your app:
 *   AwrelActivity::log('order.refunded', 'Refunded order #1024', ['amount' => 150000]);
 */
class AwrelActivity
{
    private static ?bool $tableExists = null;

    /**
     * Record an activity log entry safely (never throws if table is not migrated yet).
     *
     * @param  array<string, mixed>|null  $properties
     */
    public static function log(
        string $event,
        string $description,
        ?array $properties = null,
        ?int $userId = null,
        ?string $userName = null,
    ): void {
        if (! static::isReady()) {
            return;
        }

        try {
            $user = Auth::user();
            $request = app()->bound('request') ? request() : null;

            AwrelActivityLog::query()->create([
                'event' => mb_substr($event, 0, 64),
                'description' => mb_substr($description, 0, 255),
                'user_id' => $userId ?? ($user?->getAuthIdentifier() ? (int) $user->getAuthIdentifier() : null),
                'user_name' => $userName ?? ($user?->name ?? $user?->email ?? null),
                'ip_address' => $request?->ip(),
                'user_agent' => $request?->userAgent() ? mb_substr((string) $request->userAgent(), 0, 512) : null,
                'properties' => $properties,
                'created_at' => now(),
            ]);
        } catch (\Throwable) {
            // Logging must never break application requests.
        }
    }

    public static function pruneOlderThan(int $days = 30): int
    {
        if (! static::isReady()) {
            return 0;
        }

        return AwrelActivityLog::query()
            ->where('created_at', '<', now()->subDays(max(1, $days)))
            ->delete();
    }

    public static function resetTableCheck(): void
    {
        static::$tableExists = null;
    }

    private static function isReady(): bool
    {
        if (static::$tableExists !== null) {
            return static::$tableExists;
        }

        try {
            return static::$tableExists = Schema::hasTable('awrel_activity_logs');
        } catch (\Throwable) {
            return false;
        }
    }
}
