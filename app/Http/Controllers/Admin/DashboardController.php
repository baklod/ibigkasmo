<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Report::count(),
            'pending_review' => Report::pending()->count(),
            'under_investigation' => Report::underInvestigation()->count(),
            'in_progress' => Report::inProgress()->count(),
            'resolved' => Report::resolved()->count(),
            'closed' => Report::closed()->count(),
        ];

        // Reports by category
        $reportsByCategory = Category::withCount('reports')
            ->orderByDesc('reports_count')
            ->limit(6)
            ->get()
            ->pluck('reports_count', 'name')
            ->toArray();

        // Reports by barangay (top 6)
        $reportsByBarangay = Report::select('barangay')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('barangay')
            ->orderByDesc('count')
            ->limit(6)
            ->pluck('count', 'barangay')
            ->toArray();

        // Recent reports
        $recentReports = Report::with('category')
            ->latest()
            ->limit(5)
            ->get()
            ->map(fn($report) => [
                'id' => $report->id,
                'tracking_code' => $report->tracking_code,
                'category' => $report->category->name,
                'barangay' => $report->barangay,
                'urgency' => $report->urgency,
                'status' => $report->status,
                'created_at' => $report->created_at->toIso8601String(),
            ]);

        // Monthly reports data for line chart (last 6 months)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M');
            $count = Report::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            
            $monthlyData[] = [
                'month' => $monthName,
                'count' => $count
            ];
        }

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'reportsByCategory' => $reportsByCategory,
            'reportsByBarangay' => $reportsByBarangay,
            'recentReports' => $recentReports,
            'monthlyData' => $monthlyData,
        ]);
    }
}
