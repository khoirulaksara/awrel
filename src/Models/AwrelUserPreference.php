<?php

namespace Khoirulaksara\Awrel\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property array<string, mixed>|null $preferences
 */
class AwrelUserPreference extends Model
{
    protected $table = 'awrel_user_preferences';

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'preferences',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'preferences' => 'array',
        ];
    }
}
