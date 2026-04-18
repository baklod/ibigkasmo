<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use App\Models\ReportSupport;
use App\Models\ReportUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Mews\Captcha\Facades\Captcha;
use Intervention\Image\Facades\Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ReportController extends Controller
{
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        
        $barangays = [
            'Antonio Pascua', 'Carmen', 'Del Rosario (Banao)', 'Francia',
            'La Anunciacion', 'La Medalla', 'La Purisima', 'La Trinidad',
            'Niño Jesus', 'Perpetual Help', 'Sagrada', 'Salvacion',
            'San Agustin', 'San Andres', 'San Antonio', 'San Francisco',
            'San Isidro', 'San Jose', 'San Juan', 'San Miguel',
            'San Nicolas', 'San Pedro', 'San Rafael', 'San Ramon',
            'San Roque', 'San Vicente Norte', 'San Vicente Sur',
            'Santa Cruz Norte', 'Santa Cruz Sur', 'Santa Elena',
            'Santa Isabel', 'Santa Maria', 'Santa Teresita',
            'Santiago', 'Santo Domingo', 'Santo Niño', 'Tinawagan'
        ];

        return Inertia::render('Report/Create', [
            'categories' => $categories,
            'barangays' => $barangays,
        ]);
    }

    public function store(Request $request)
    {
        // Rate limiting - 3 reports per day per IP
        $ipKey = 'report:' . $request->ip();
        if (RateLimiter::tooManyAttempts($ipKey, 3)) {
            return back()->withErrors([
                'rate_limit' => 'You have reached the maximum number of reports (3) per day. Please try again tomorrow.'
            ]);
        }

        // Validate CAPTCHA
        $request->validate([
            'captcha' => 'required|captcha',
        ], [
            'captcha.captcha' => 'The CAPTCHA code is incorrect. Please try again.',
        ]);

        // Validate request
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'urgency' => 'required|in:Low,Medium,High,Emergency',
            'barangay' => 'required|string|max:255',
            'location' => 'required|string|max:500',
            'landmark' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'required|string|min:20|max:5000',
            'evidence' => 'nullable|array',
            'evidence.*' => 'file|mimes:jpg,jpeg,png,gif,mp4,mov,pdf|max:51200',
        ]);

        // Generate unique tracking code
        $trackingCode = $this->generateTrackingCode();

        // Process uploaded files
        $evidencePaths = [];
        if ($request->hasFile('evidence')) {
            foreach ($request->file('evidence') as $file) {
                $path = $this->processAndStoreFile($file);
                if ($path) {
                    $evidencePaths[] = $path;
                }
            }
        }

        // Create report
        $report = Report::create([
            'tracking_code' => $trackingCode,
            'category_id' => $validated['category_id'],
            'barangay' => $validated['barangay'],
            'location' => $validated['location'],
            'landmark' => $validated['landmark'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'description' => $validated['description'],
            'urgency' => $validated['urgency'],
            'evidence_paths' => $evidencePaths,
            'status' => Report::STATUS_PENDING,
            'ip_hash' => hash('sha256', $request->ip()),
        ]);

        // Create initial update
        ReportUpdate::create([
            'report_id' => $report->id,
            'message' => 'Report submitted successfully. Awaiting admin review.',
            'status' => Report::STATUS_PENDING,
        ]);

        // Increment rate limiter
        RateLimiter::hit($ipKey, 86400); // 24 hours

        return redirect()->route('report.success', ['code' => $trackingCode]);
    }

    public function success(Request $request)
    {
        $trackingCode = $request->query('code');
        
        if (!$trackingCode) {
            return redirect()->route('home');
        }

        return Inertia::render('Report/Success', [
            'trackingCode' => $trackingCode,
        ]);
    }

    public function track(Request $request)
    {
        $trackingCode = $request->query('code');
        $report = null;

        if ($trackingCode) {
            $report = Report::with(['category', 'updates', 'assignment.department'])
                ->where('tracking_code', strtoupper($trackingCode))
                ->first();
        }

        $ipHash = hash('sha256', $request->ip());

        return Inertia::render('Track/TrackReport', [
            'trackingCode' => $trackingCode,
            'report' => $report ? $this->formatReportForPublic($report, $ipHash) : null,
        ]);
    }

    public function showPublic(Request $request, $trackingCode)
    {
        $report = Report::with(['category', 'updates', 'assignment.department'])
            ->where('tracking_code', strtoupper($trackingCode))
            ->firstOrFail();

        $ipHash = hash('sha256', $request->ip());

        return response()->json([
            'success' => true,
            'data' => $this->formatReportForPublic($report, $ipHash),
        ]);
    }

    public function findDuplicates(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'description' => 'required|string|min:20|max:5000',
        ]);

        $radiusMeters = 100;
        $lat = (float) $validated['latitude'];
        $lng = (float) $validated['longitude'];
        $categoryId = (int) $validated['category_id'];
        $description = (string) $validated['description'];

        $earthRadius = 6371000;
        $haversine = "($earthRadius * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))";

        $candidates = Report::query()
            ->where('category_id', $categoryId)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->where('created_at', '>=', now()->subDays(60))
            ->select([
                'id',
                'tracking_code',
                'category_id',
                'barangay',
                'location',
                'description',
                'status',
                'urgency',
                'created_at',
            ])
            ->selectRaw("$haversine as distance_m", [$lat, $lng, $lat])
            ->withCount('supports')
            ->having('distance_m', '<=', $radiusMeters)
            ->orderBy('distance_m')
            ->limit(30)
            ->get();

        $matches = $candidates
            ->map(function ($report) use ($description) {
                $similarity = $this->textSimilarityScore($description, (string) $report->description);
                return [
                    'id' => $report->id,
                    'tracking_code' => $report->tracking_code,
                    'barangay' => $report->barangay,
                    'location' => $report->location,
                    'status' => $report->status,
                    'urgency' => $report->urgency,
                    'created_at' => $report->created_at->toIso8601String(),
                    'distance_m' => (int) round((float) $report->distance_m),
                    'supports_count' => (int) $report->supports_count,
                    'similarity' => $similarity,
                    'description_preview' => Str::limit($report->description, 140),
                ];
            })
            ->filter(fn ($row) => $row['similarity'] >= 0.28)
            ->sortBy([
                ['similarity', 'desc'],
                ['distance_m', 'asc'],
                ['created_at', 'desc'],
            ])
            ->values()
            ->take(5);

        return response()->json([
            'success' => true,
            'data' => [
                'radius_m' => $radiusMeters,
                'matches' => $matches,
            ],
        ]);
    }

    public function support(Request $request, Report $report)
    {
        $ipHash = hash('sha256', $request->ip());

        $support = ReportSupport::firstOrCreate([
            'report_id' => $report->id,
            'ip_hash' => $ipHash,
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'tracking_code' => $report->tracking_code,
                'supports_count' => $report->supports()->count(),
                'created' => $support->wasRecentlyCreated,
            ],
        ]);
    }

    private function generateTrackingCode(): string
    {
        do {
            $year = date('Y');
            $random = Str::upper(Str::random(4));
            $code = "BIGKAS-{$year}-{$random}";
        } while (Report::where('tracking_code', $code)->exists());

        return $code;
    }

    private function processAndStoreFile($file): ?string
    {
        try {
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = Str::uuid() . '.' . $extension;
            $publicEvidenceDir = public_path('evidence');

            if (!File::exists($publicEvidenceDir)) {
                File::makeDirectory($publicEvidenceDir, 0755, true);
            }

            $storedFilePath = $publicEvidenceDir . DIRECTORY_SEPARATOR . $filename;

            // Store directly in public/evidence so files are web-accessible without storage symlink.
            $file->move($publicEvidenceDir, $filename);

            // Strip EXIF data if it's an image.
            if (in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
                $this->stripExifData($storedFilePath);
            }

            return '/evidence/' . $filename;
        } catch (\Exception $e) {
            \Log::error('File upload error: ' . $e->getMessage());
            return null;
        }
    }

    private function stripExifData(string $filePath): void
    {
    try {
        $manager = new ImageManager(new Driver());
        $image = $manager->read($filePath);
        $image->save($filePath);
    } catch (\Exception $e) {
        \Log::error('EXIF stripping error: ' . $e->getMessage());
    }
}

    private function formatReportForPublic(Report $report, ?string $currentIpHash = null): array
    {
        return [
            'id' => $report->id,
            'tracking_code' => $report->tracking_code,
            'category' => $report->category->name,
            'barangay' => $report->barangay,
            'location' => $report->location,
            'landmark' => $report->landmark,
            'description' => $report->description,
            'urgency' => $report->urgency,
            'status' => $report->status,
            'created_at' => $report->created_at->toIso8601String(),
            'updated_at' => $report->updated_at->toIso8601String(),
            'evidence_count' => count($report->evidence_paths ?? []),
            'supports_count' => (int) $report->supports()->count(),
            'user_has_supported' => $currentIpHash ? $report->supports()->where('ip_hash', $currentIpHash)->exists() : false,
            'updates' => $report->updates->map(fn($update) => [
                'message' => $update->message,
                'status' => $update->status,
                'date' => $update->created_at->toIso8601String(),
            ]),
            'assigned_department' => $report->assignment?->department?->name,
        ];
    }

    private function textSimilarityScore(string $a, string $b): float
    {
        $tokensA = $this->tokenizeForSimilarity($a);
        $tokensB = $this->tokenizeForSimilarity($b);

        if (count($tokensA) === 0 || count($tokensB) === 0) {
            return 0.0;
        }

        $setA = array_unique($tokensA);
        $setB = array_unique($tokensB);

        $intersection = array_intersect($setA, $setB);
        $union = array_unique(array_merge($setA, $setB));

        if (count($union) === 0) {
            return 0.0;
        }

        return count($intersection) / count($union);
    }

    private function tokenizeForSimilarity(string $text): array
    {
        $t = mb_strtolower($text);
        $t = preg_replace('/[^a-z0-9\s]+/u', ' ', $t);
        $t = preg_replace('/\s+/u', ' ', $t);
        $t = trim($t);

        if ($t === '') {
            return [];
        }

        $words = explode(' ', $t);
        $words = array_filter($words, fn ($w) => mb_strlen($w) >= 3);
        $words = array_values($words);

        return $words;
    }
}
