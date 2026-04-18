<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumBan;
use App\Models\ForumComment;
use App\Models\ForumSetting;
use App\Models\ForumTopic;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ForumController extends Controller
{
    public function index()
    {
        $settings = ForumSetting::current();

        $topics = ForumTopic::query()
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn ($t) => [
                'id' => $t->id,
                'title' => $t->title,
                'category' => $t->category,
                'author_name' => $t->author_name,
                'ip_address' => $t->ip_address,
                'created_at' => $t->created_at->toIso8601String(),
            ]);

        $comments = ForumComment::query()
            ->with('topic:id,title')
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'topic_id' => $c->forum_topic_id,
                'topic_title' => $c->topic?->title,
                'author_name' => $c->author_name,
                'ip_address' => $c->ip_address,
                'body' => \Str::limit($c->body, 140),
                'created_at' => $c->created_at->toIso8601String(),
            ]);

        $activeBans = ForumBan::query()
            ->where('banned_until', '>', now())
            ->latest('banned_until')
            ->limit(50)
            ->get()
            ->map(fn ($b) => [
                'id' => $b->id,
                'ip_address' => $b->ip_address,
                'banned_until' => $b->banned_until->toIso8601String(),
                'reason' => $b->reason,
                'created_at' => $b->created_at->toIso8601String(),
            ]);

        return Inertia::render('Admin/Forum', [
            'settings' => [
                'topics_per_minute' => (int) $settings->topics_per_minute,
                'comments_per_minute' => (int) $settings->comments_per_minute,
                'default_ban_minutes' => (int) $settings->default_ban_minutes,
                'auto_ban_minutes' => (int) $settings->auto_ban_minutes,
            ],
            'topics' => $topics,
            'comments' => $comments,
            'activeBans' => $activeBans,
        ]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'topics_per_minute' => 'required|integer|min:0|max:1000',
            'comments_per_minute' => 'required|integer|min:0|max:5000',
            'default_ban_minutes' => 'required|integer|min:1|max:43200',
            'auto_ban_minutes' => 'required|integer|min:1|max:43200',
        ]);

        $settings = ForumSetting::current();
        $settings->update($data);

        return back();
    }

    public function ban(Request $request)
    {
        $data = $request->validate([
            'ip_address' => 'required|string|max:45',
            'minutes' => 'required|integer|min:1|max:43200',
            'reason' => 'nullable|string|max:255',
        ]);

        $until = now()->addMinutes((int) $data['minutes']);

        $ban = ForumBan::query()
            ->where('ip_address', $data['ip_address'])
            ->where('banned_until', '>', now())
            ->latest('banned_until')
            ->first();

        if ($ban) {
            $ban->update([
                'banned_until' => $until,
                'reason' => $data['reason'] ?? $ban->reason,
                'created_by' => $request->user()?->id,
            ]);
        } else {
            ForumBan::create([
                'ip_address' => $data['ip_address'],
                'banned_until' => $until,
                'reason' => $data['reason'],
                'created_by' => $request->user()?->id,
            ]);
        }

        return back();
    }

    public function unban(ForumBan $ban)
    {
        $ban->update(['banned_until' => now()]);
        return back();
    }
}

