<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumSetting extends Model
{
    protected $fillable = [
        'topics_per_minute',
        'comments_per_minute',
        'default_ban_minutes',
        'auto_ban_minutes',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'topics_per_minute' => 3,
            'comments_per_minute' => 10,
            'default_ban_minutes' => 30,
            'auto_ban_minutes' => 30,
        ]);
    }
}

