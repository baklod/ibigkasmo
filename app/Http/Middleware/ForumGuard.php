<?php

namespace App\Http\Middleware;

use App\Models\ForumBan;
use App\Models\ForumSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class ForumGuard
{
    public function handle(Request $request, Closure $next)
    {
        $ip = (string) $request->ip();
        if ($ip !== '' && $this->isBanned($ip)) {
            throw ValidationException::withMessages([
                'body' => 'You are temporarily banned from posting in the forum.',
            ]);
        }

        $settings = ForumSetting::current();
        $type = $this->resolveType($request);
        if ($type !== null) {
            $limit = $type === 'topic'
                ? (int) $settings->topics_per_minute
                : (int) $settings->comments_per_minute;

            if ($limit > 0 && $ip !== '') {
                $count = $this->incrementRate($type, $ip);
                if ($count > $limit) {
                    $this->autoBan($ip, (int) $settings->auto_ban_minutes, $type);
                    throw ValidationException::withMessages([
                        'body' => 'Too many posts. Please wait before trying again.',
                    ]);
                }
            }
        }

        return $next($request);
    }

    private function resolveType(Request $request): ?string
    {
        if ($request->isMethod('post') && $request->routeIs('forum.store')) return 'topic';
        if ($request->isMethod('post') && $request->routeIs('forum.comment')) return 'comment';
        return null;
    }

    private function incrementRate(string $type, string $ip): int
    {
        $bucket = now()->format('YmdHi');
        $key = "forum_rate:{$type}:{$ip}:{$bucket}";
        $value = Cache::increment($key);
        Cache::put($key, $value, 70);
        return (int) $value;
    }

    private function isBanned(string $ip): bool
    {
        return ForumBan::query()
            ->where('ip_address', $ip)
            ->where('banned_until', '>', now())
            ->exists();
    }

    private function autoBan(string $ip, int $minutes, string $type): void
    {
        $minutes = max(1, min(43200, $minutes));
        $until = now()->addMinutes($minutes);

        $ban = ForumBan::query()
            ->where('ip_address', $ip)
            ->where('banned_until', '>', now())
            ->latest('banned_until')
            ->first();

        if ($ban) {
            if ($ban->banned_until->lt($until)) {
                $ban->update([
                    'banned_until' => $until,
                    'reason' => "Auto-ban: rate limit exceeded ({$type})",
                ]);
            }
            return;
        }

        ForumBan::create([
            'ip_address' => $ip,
            'banned_until' => $until,
            'reason' => "Auto-ban: rate limit exceeded ({$type})",
        ]);
    }
}

