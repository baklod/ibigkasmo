<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Department;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with(['category', 'assignment.department']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('urgency')) {
            $query->where('urgency', $request->urgency);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('tracking_code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('barangay', 'like', "%{$search}%");
            });
        }

        $reports = $query->latest()->paginate(20)->through(fn($report) => [
            'id' => $report->id,
            'tracking_code' => $report->tracking_code,
            'category' => $report->category->name,
            'category_id' => $report->category_id,
            'barangay' => $report->barangay,
            'location' => $report->location,
            'landmark' => $report->landmark,
            'description' => \Str::limit($report->description, 100),
            'urgency' => $report->urgency,
            'status' => $report->status,
            'evidence_count' => count($report->evidence_paths ?? []),
            'assigned_department' => $report->assignment?->department?->name,
            'created_at' => $report->created_at->toIso8601String(),
            'updated_at' => $report->updated_at->toIso8601String(),
        ]);

        $categories = Category::where('is_active', true)->get(['id', 'name']);

        return Inertia::render('Admin/Reports', [
            'reports' => $reports,
            'categories' => $categories,
            'filters' => $request->only(['status', 'category', 'urgency', 'search']),
        ]);
    }

    public function map()
    {
        $reports = Report::with(['category', 'assignment.department'])
            ->withCount('supports')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(fn($report) => [
                'id' => $report->id,
                'tracking_code' => $report->tracking_code,
                'category' => $report->category->name,
                'location' => $report->location,
                'latitude' => (float) $report->latitude,
                'longitude' => (float) $report->longitude,
                'status' => $report->status,
                'urgency' => $report->urgency,
                'supports_count' => (int) $report->supports_count,
                'created_at' => $report->created_at->format('M d, Y'),
            ]);

        return Inertia::render('Admin/Map', [
            'reports' => $reports,
        ]);
    }

    public function show(Report $report)
    {
        $report->load(['category', 'updates.creator', 'assignment.department']);

        $departments = Department::where('is_active', true)->get(['id', 'name']);

        return Inertia::render('Admin/ReportDetails', [
            'report' => [
                'id' => $report->id,
                'tracking_code' => $report->tracking_code,
                'category_id' => $report->category_id,
                'category_name' => $report->category->name,
                'barangay' => $report->barangay,
                'location' => $report->location,
                'landmark' => $report->landmark,
                'description' => $report->description,
                'urgency' => $report->urgency,
                'status' => $report->status,
                'evidence_paths' => $report->evidence_paths,
                'assigned_department_id' => $report->assignment?->department_id,
                'assigned_department' => $report->assignment?->department?->name,
                'created_at' => $report->created_at->toIso8601String(),
                'updated_at' => $report->updated_at->toIso8601String(),
                'updates' => $report->updates->map(fn($update) => [
                    'id' => $update->id,
                    'message' => $update->message,
                    'status' => $update->status,
                    'created_by' => $update->creator?->name ?? 'System',
                    'created_at' => $update->created_at->toIso8601String(),
                ]),
            ],
            'departments' => $departments,
        ]);
    }

    public function updateStatus(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', [
                Report::STATUS_PENDING,
                Report::STATUS_INVESTIGATION,
                Report::STATUS_PROGRESS,
                Report::STATUS_RESOLVED,
                Report::STATUS_CLOSED,
                Report::STATUS_REJECTED,
            ]),
            'message' => 'required|string|min:5|max:1000',
        ]);

        // Update report status
        $report->update([
            'status' => $validated['status'],
            'resolved_at' => in_array($validated['status'], [Report::STATUS_RESOLVED, Report::STATUS_CLOSED]) 
                ? now() 
                : $report->resolved_at,
        ]);

        // Create update record
        ReportUpdate::create([
            'report_id' => $report->id,
            'message' => $validated['message'],
            'status' => $validated['status'],
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Status updated successfully.');
    }

    public function assign(Request $request, Report $report)
    {
        try {
            $validated = $request->validate([
                'department_id' => 'required|integer|exists:departments,id',
                'message' => 'nullable|string|max:1000',
            ]);

            // Remove existing assignment if any
            $report->assignment()->delete();

            // Create new assignment
            $assignment = Assignment::create([
                'report_id' => $report->id,
                'user_id' => null, // Department assignment, not user assignment
                'department_id' => (int) $validated['department_id'],
                'assigned_by' => auth()->id(),
                'notes' => $validated['message'] ?? null,
                'assigned_at' => now(),
                'status' => 'assigned',
            ]);

            // Update report status
            $report->update(['status' => Report::STATUS_INVESTIGATION]);

            // Create update record
            $department = Department::find($validated['department_id']);
            ReportUpdate::create([
                'report_id' => $report->id,
                'message' => $validated['message'] ?? "Assigned to {$department->name}",
                'status' => Report::STATUS_INVESTIGATION,
                'created_by' => auth()->id(),
            ]);

            return back()->with('success', "Report assigned to {$department->name}.");
        } catch (\Exception $e) {
            \Log::error('Assignment error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to assign report: ' . $e->getMessage()]);
        }
    }
}
