<?php

namespace Khoirulaksara\Awrel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * @property int $id
 * @property string|null $tenant_id
 * @property array<string, mixed>|null $settings
 */
class AwrelSetting extends Model
{
    protected $table = 'awrel_settings';

    /** @var list<string> */
    protected $fillable = ['tenant_id', 'settings'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    /**
     * Get the settings record for the given tenant (or global singleton when null),
     * creating it with defaults if needed.
     */
    public static function record(?string $tenantId = null): self
    {
        $hasTenantColumn = static::hasTenantColumn();
        $defaults = collect(config('awrel', []))->except('presets')->all();

        if (! $hasTenantColumn || $tenantId === null || $tenantId === '') {
            $query = static::query();
            if ($hasTenantColumn) {
                $query->whereNull('tenant_id');
            }

            return $query->first() ?? static::query()->create(
                $hasTenantColumn
                    ? ['tenant_id' => null, 'settings' => $defaults]
                    : ['settings' => $defaults]
            );
        }

        $existing = static::query()->where('tenant_id', $tenantId)->first();
        if ($existing !== null) {
            return $existing;
        }

        // Seed new tenant from global settings (if present) or config defaults
        $global = static::query()->whereNull('tenant_id')->first();
        $seed = is_array($global?->settings) ? $global->settings : $defaults;

        return static::query()->create([
            'tenant_id' => $tenantId,
            'settings' => $seed,
        ]);
    }

    public static function hasTenantColumn(): bool
    {
        try {
            return Schema::hasTable('awrel_settings') && Schema::hasColumn('awrel_settings', 'tenant_id');
        } catch (\Throwable) {
            return false;
        }
    }
}
