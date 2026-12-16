<?php

namespace Khoirulaksara\Awrel\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $event
 * @property string $description
 * @property int|null $user_id
 * @property string|null $user_name
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property array<string, mixed>|null $properties
 * @property \Illuminate\Support\Carbon $created_at
 */
class AwrelActivityLog extends Model
{
    public $timestamps = false;

    protected $table = 'awrel_activity_logs';

    /** @var list<string> */
    protected $fillable = [
        'event',
        'description',
        'user_id',
        'user_name',
        'ip_address',
        'user_agent',
        'properties',
        'created_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'properties' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
