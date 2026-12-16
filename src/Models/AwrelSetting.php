<?php

namespace Khoirulaksara\Awrel\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property array<string, mixed>|null $settings
 */
class AwrelSetting extends Model
{
    protected $table = 'awrel_settings';

    /** @var list<string> */
    protected $fillable = ['settings'];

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
     * Get the singleton settings record, creating it with defaults if needed.
     */
    public static function record(): self
    {
        return static::query()->first() ?? static::query()->create([
            'settings' => collect(config('awrel', []))
                ->except('presets')
                ->all(),
        ]);
    }
}
