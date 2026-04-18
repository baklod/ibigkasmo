<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransparencyController extends Controller
{
    public function index()
    {
        // Statistics
        $stats = [
            'total' => Report::count(),
            'resolved' => Report::resolved()->count(),
            'inProgress' => Report::inProgress()->count(),
            'resolutionRate' => Report::count() > 0 
                ? round((Report::resolved()->count() / Report::count()) * 100) 
                : 0,
        ];

        // Reports by category
        $categoryStats = Category::withCount('reports')
            ->get()
            ->pluck('reports_count', 'name')
            ->toArray();

        // Recently resolved reports
        $resolvedReports = Report::with('category')
            ->whereIn('status', [Report::STATUS_RESOLVED, Report::STATUS_CLOSED])
            ->latest('updated_at')
            ->limit(50)
            ->get()
            ->map(fn($report) => [
                'tracking_code' => $report->tracking_code,
                'category' => $report->category->name,
                'barangay' => $report->barangay,
                'location' => $report->location,
                'description' => \Str::limit($report->description, 100),
                'status' => $report->status,
                'resolved_at' => $report->updated_at->toIso8601String(),
            ]);

        // Trending Issues (most supported, not resolved)
        $trendingIssues = Report::with('category')
            ->whereNotIn('status', [Report::STATUS_RESOLVED, Report::STATUS_CLOSED, Report::STATUS_REJECTED])
            ->withCount('supports')
            ->orderByDesc('supports_count')
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn($report) => [
                'tracking_code' => $report->tracking_code,
                'category' => $report->category->name,
                'barangay' => $report->barangay,
                'location' => $report->location,
                'description' => \Str::limit($report->description, 120),
                'status' => $report->status,
                'supports_count' => (int) $report->supports_count,
                'created_at' => $report->created_at->toIso8601String(),
            ]);

        return Inertia::render('Public/Transparency', [
            'stats' => $stats,
            'categoryStats' => $categoryStats,
            'resolvedReports' => $resolvedReports,
            'trendingIssues' => $trendingIssues,
        ]);
    }
}
