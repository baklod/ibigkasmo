<?php

namespace App\Http\Controllers;

use App\Models\ForumTopic;
use App\Models\ForumComment;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;

class ForumController extends Controller
{
    public function index()
    {
        $topics = ForumTopic::withCount('comments')
            ->latest()
            ->paginate(15);

        $stats = [
            'discussions' => ForumTopic::count(),
            'members' => ForumTopic::distinct('author_name')->count('author_name'),
            'replies' => ForumComment::count(),
            'online' => $this->getOnlineCount(),
        ];

        $categoryCounts = ForumTopic::query()
            ->select('category')
            ->selectRaw('count(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category');

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['name'])
            ->map(fn ($cat) => [
                'id' => $cat->name,
                'name' => $cat->name,
                'count' => (int) ($categoryCounts[$cat->name] ?? 0),
            ]);

        $popularTopics = ForumTopic::withCount('comments')
            ->orderBy('comments_count', 'desc')
            ->limit(5)
            ->get()
            ->map(fn($topic) => [
                'id' => $topic->id,
                'title' => $topic->title,
                'replies' => $topic->comments_count
            ]);

        $discussions = $topics->map(fn($topic) => [
            'id' => $topic->id,
            'title' => $topic->title,
            'author' => $topic->author_name,
            'time' => $topic->created_at->diffForHumans(),
            'category' => $topic->category,
            'excerpt' => \Str::limit($topic->body, 150),
            'replies' => $topic->comments_count,
            'views' => $topic->views ?? 0
        ]);

        return Inertia::render('Forum/Index', [
            'stats' => $stats,
            'discussions' => $discussions,
            'categories' => $categories,
            'popularTopics' => $popularTopics
        ]);
    }

    public function create()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['name'])
            ->map(fn ($cat) => ['id' => $cat->name, 'name' => $cat->name])
            ->values()
            ->all();

        if (count($categories) === 0) {
            $categories = ForumTopic::query()
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->map(fn ($cat) => ['id' => $cat, 'name' => $cat])
                ->values()
                ->all();
        }

        return Inertia::render('Forum/Create', ['categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'body'        => 'required|string|max:5000',
            'author_name' => 'nullable|string|max:60',
            'category'    => 'required|string|max:60',
        ]);

        $data['author_name'] = $data['author_name'] ?: 'Anonymous';
        $data['ip_address'] = $request->ip();
        $data['user_agent'] = $request->userAgent();

        $topic = ForumTopic::create($data);

        return redirect()->route('forum.show', $topic->id);
    }

    public function show(ForumTopic $forumTopic)
    {
        $forumTopic->increment('views');

        $forumTopic->load(['comments' => fn($q) => $q->oldest()]);

        return Inertia::render('Forum/Show', ['topic' => $forumTopic]);
    }

    public function storeComment(Request $request, ForumTopic $forumTopic)
    {
        $data = $request->validate([
            'body'        => 'required|string|max:2000',
            'author_name' => 'nullable|string|max:60',
        ]);

        $data['author_name'] = $data['author_name'] ?: 'Anonymous';
        $data['forum_topic_id'] = $forumTopic->id;
        $data['ip_address'] = $request->ip();
        $data['user_agent'] = $request->userAgent();

        ForumComment::create($data);

        return back();
    }

    public function presencePing(Request $request)
    {
        $device = $request->query('device');
        if (!is_string($device) || $device === '' || strlen($device) > 120) {
            $device = sha1($request->ip() . '|' . (string) $request->userAgent());
        }

        $now = now()->timestamp;
        $ttlSeconds = 90;
        $cacheKey = 'presence_devices';

        $devices = Cache::get($cacheKey, []);
        if (!is_array($devices)) $devices = [];

        foreach ($devices as $id => $ts) {
            if (!is_int($ts) || ($now - $ts) > $ttlSeconds) unset($devices[$id]);
        }

        $devices[$device] = $now;
        Cache::put($cacheKey, $devices, $ttlSeconds + 30);

        return response()->json(['count' => count($devices)]);
    }

    private function getOnlineCount(): int
    {
        $now = now()->timestamp;
        $ttlSeconds = 90;
        $cacheKey = 'presence_devices';

        $devices = Cache::get($cacheKey, []);
        if (!is_array($devices)) return 0;

        $changed = false;
        foreach ($devices as $id => $ts) {
            if (!is_int($ts) || ($now - $ts) > $ttlSeconds) {
                unset($devices[$id]);
                $changed = true;
            }
        }

        if ($changed) Cache::put($cacheKey, $devices, $ttlSeconds + 30);

        return count($devices);
    }
}
