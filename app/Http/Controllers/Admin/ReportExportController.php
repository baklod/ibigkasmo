<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportExportController extends Controller
{
    public function exportMonthly(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // Basic Stats
        $totalCases = Report::whereBetween('created_at', [$startDate, $endDate])->count();
        $resolvedCases = Report::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', [Report::STATUS_RESOLVED, Report::STATUS_CLOSED])
            ->count();
        $pendingCases = Report::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', Report::STATUS_PENDING)
            ->count();
        $inProgressCases = Report::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', [Report::STATUS_INVESTIGATION, Report::STATUS_PROGRESS])
            ->count();

        // Top Issues (Categories)
        $topIssues = Report::whereBetween('created_at', [$startDate, $endDate])
            ->select('category_id', \DB::raw('count(*) as count'))
            ->groupBy('category_id')
            ->orderByDesc('count')
            ->with('category')
            ->limit(5)
            ->get();

        // Top Barangays
        $topBarangays = Report::whereBetween('created_at', [$startDate, $endDate])
            ->select('barangay', \DB::raw('count(*) as count'))
            ->groupBy('barangay')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        $data = [
            'month_name' => $startDate->format('F Y'),
            'total_cases' => $totalCases,
            'resolved_cases' => $resolvedCases,
            'pending_cases' => $pendingCases,
            'in_progress_cases' => $inProgressCases,
            'top_issues' => $topIssues,
            'top_barangays' => $topBarangays,
            'generated_at' => now()->format('M d, Y h:i A'),
        ];

        $pdf = Pdf::loadView('pdf.monthly-report', $data);
        
        return $pdf->download("E-BigkasMo-Monthly-Report-{$startDate->format('M-Y')}.pdf");
    }
}
