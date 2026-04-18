<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumBan extends Model
{
    protected $fillable = [
        'ip_address',
        'banned_until',
        'reason',
        'created_by',
    ];

    protected $casts = [
        'banned_until' => 'datetime',
    ];
}

