<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransparencyController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReportExportController as AdminReportExportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Report Routes
Route::get('/report', [ReportController::class, 'create'])->name('report.create');
Route::post('/report', [ReportController::class, 'store'])->name('report.store');
Route::get('/report/success', [ReportController::class, 'success'])->name('report.success');

// Track Report
Route::get('/track', [ReportController::class, 'track'])->name('report.track');


// About Page
use App\Http\Controllers\AboutController;
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Forum Routes
Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
Route::get('/forum/create', [ForumController::class, 'create'])->name('forum.create');
Route::post('/forum', [ForumController::class, 'store'])->middleware('forum.guard')->name('forum.store');
Route::get('/forum/{forumTopic}', [ForumController::class, 'show'])->name('forum.show');
Route::post('/forum/{forumTopic}/comments', [ForumController::class, 'storeComment'])->middleware('forum.guard')->name('forum.comment');
Route::get('/presence/ping', [ForumController::class, 'presencePing'])->name('presence.ping');

// Transparency Portal
Route::get('/transparency', [TransparencyController::class, 'index'])->name('transparency');

// API Routes for public access
Route::get('/api/categories', function () {
    return response()->json([
        'success' => true,
        'data' => \App\Models\Category::where('is_active', true)->get(['id', 'name', 'description']),
    ]);
});

Route::get('/api/reports/track/{trackingCode}', [ReportController::class, 'showPublic']);
Route::post('/api/reports/duplicates', [ReportController::class, 'findDuplicates']);
Route::post('/api/reports/{report}/support', [ReportController::class, 'support']);

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');

// Protected Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Reports Management
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [AdminReportController::class, 'show'])->name('reports.show');
    Route::put('/reports/{report}/status', [AdminReportController::class, 'updateStatus'])->name('reports.status');
    Route::post('/reports/{report}/assign', [AdminReportController::class, 'assign'])->name('reports.assign');

    // Map View
    Route::get('/map', [AdminReportController::class, 'map'])->name('reports.map');

    // Report Exports
    Route::get('/reports/export/monthly', [AdminReportExportController::class, 'exportMonthly'])->name('reports.export.monthly');
});

/*
|--------------------------------------------------------------------------
| CAPTCHA Route
|--------------------------------------------------------------------------
*/
Route::get('/captcha', function () {
    return captcha_img();
})->name('captcha');

// Include extra admin routes for Users, Categories, Departments
require __DIR__.'/admin_extra_routes.php';
