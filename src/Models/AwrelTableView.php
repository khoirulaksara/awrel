<?php

namespace Khoirulaksara\Awrel\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $resource_path
 * @property string $name
 * @property string $query_string
 * @property bool $is_shared
 */
class AwrelTableView extends Model
{
    protected $table = 'awrel_table_views';

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'resource_path',
        'name',
        'query_string',
        'is_shared',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_shared' => 'boolean',
        ];
    }
}
