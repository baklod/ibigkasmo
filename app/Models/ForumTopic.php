<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumTopic extends Model
{
    protected $fillable = ['title', 'body', 'author_name', 'category', 'views', 'ip_address', 'user_agent'];

    protected $casts = [
        'views' => 'integer',
    ];

    public function comments()
    {
        return $this->hasMany(ForumComment::class);
    }
}
