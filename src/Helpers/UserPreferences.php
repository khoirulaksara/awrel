<?php

namespace Khoirulaksara\Awrel\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Khoirulaksara\Awrel\Models\AwrelUserPreference;

/**
 * Stores lightweight per-user visual preferences that override global/tenant defaults
 * without mutating shared workspace settings.
 */
class UserPreferences
{
    private const CACHE_PREFIX = 'awrel_user_prefs:';

    private const CACHE_TTL_SECONDS = 300;

    /** @var list<string> */
    public const ALLOWED_KEYS = [
        'density',
        'topbar_style',
        'card_style',
        'sidebar_position',
        'sidebar_active_style',
        'table_striped_rows',
        'ambient_gradient',
    ];

    /** @var list<string> */
    public const PROFILE_KEYS = [
        'avatar_path',
        'job_title',
        'phone',
        'bio',
    ];

    /** @var array<int, array<string, mixed>> */
    private static array $memory = [];

    /**
     * @return array<string, mixed>
     */
    public static function all(?int $userId = null): array
    {
        $id = $userId ?? static::resolveUserId();
        if ($id === null) {
            return [];
        }

        if (isset(static::$memory[$id])) {
            return static::$memory[$id];
        }

        $cacheKey = self::CACHE_PREFIX.$id;

        try {
            $cached = Cache::get($cacheKey);
            if (is_array($cached)) {
                return static::$memory[$id] = $cached;
            }
        } catch (\Throwable) {
            // Cache unavailable in minimal test environments.
        }

        try {
            if (! Schema::hasTable('awrel_user_preferences')) {
                return static::$memory[$id] = [];
            }

            $record = AwrelUserPreference::query()->where('user_id', $id)->first();
            $prefs = is_array($record?->preferences) ? $record->preferences : [];

            Cache::put($cacheKey, $prefs, self::CACHE_TTL_SECONDS);

            return static::$memory[$id] = $prefs;
        } catch (\Throwable) {
            return static::$memory[$id] = [];
        }
    }

    public static function get(string $key, mixed $default = null, ?int $userId = null): mixed
    {
        $prefs = static::all($userId);

        return array_key_exists($key, $prefs) && $prefs[$key] !== null && $prefs[$key] !== ''
            ? $prefs[$key]
            : $default;
    }

    /**
     * @param  array<string, mixed>  $preferences
     */
    public static function save(array $preferences, ?int $userId = null): void
    {
        $id = $userId ?? static::resolveUserId();
        if ($id === null) {
            return;
        }

        $allowed = array_merge(self::ALLOWED_KEYS, self::PROFILE_KEYS);
        $filtered = array_intersect_key($preferences, array_flip($allowed));

        $record = AwrelUserPreference::query()->firstOrNew(['user_id' => $id]);
        $merged = array_merge(is_array($record->preferences) ? $record->preferences : [], $filtered);
        $record->preferences = $merged;
        $record->save();

        static::flush($id);
    }

    public static function reset(?int $userId = null): void
    {
        $id = $userId ?? static::resolveUserId();
        if ($id === null) {
            return;
        }

        try {
            if (Schema::hasTable('awrel_user_preferences')) {
                AwrelUserPreference::query()->where('user_id', $id)->delete();
            }
        } catch (\Throwable) {
            // Ignore when table is not migrated yet.
        }

        static::flush($id);
    }

    /**
     * Override in-memory preferences (useful for testing).
     *
     * @param  array<string, mixed>  $preferences
     */
    public static function setOverride(array $preferences, int $userId = 0): void
    {
        static::$memory[$userId] = array_intersect_key($preferences, array_flip(self::ALLOWED_KEYS));
    }

    public static function flush(?int $userId = null): void
    {
        if ($userId !== null) {
            unset(static::$memory[$userId]);
            try {
                Cache::forget(self::CACHE_PREFIX.$userId);
            } catch (\Throwable) {
            }

            return;
        }

        static::$memory = [];
    }

    public static function avatarUrl(?int $userId = null): ?string
    {
        $path = static::get('avatar_path', null, $userId);
        if (! is_string($path) || $path === '') {
            return null;
        }

        try {
            $disk = Storage::disk('public');
            $url = $disk->url($path);
            $fullPath = $disk->path($path);
            if (is_file($fullPath)) {
                $mtime = @filemtime($fullPath);
                if (is_int($mtime)) {
                    $sep = str_contains($url, '?') ? '&' : '?';

                    return $url.$sep.'v='.$mtime;
                }
            }

            return $url;
        } catch (\Throwable) {
            return null;
        }
    }

    private static function resolveUserId(): ?int
    {
        try {
            $id = Auth::id();

            return $id !== null ? (int) $id : null;
        } catch (\Throwable) {
            return null;
        }
    }
}
