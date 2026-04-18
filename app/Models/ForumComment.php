<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumComment extends Model
{
    protected $fillable = ['forum_topic_id', 'body', 'author_name', 'ip_address', 'user_agent'];

    public function topic()
    {
        return $this->belongsTo(ForumTopic::class);
    }
}
