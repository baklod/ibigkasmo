<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Report::count(),
            'resolved' => Report::resolved()->count(),
            'inProgress' => Report::inProgress()->count(),
            'departments' => 5,
        ];

        return Inertia::render('Home', [
            'stats' => $stats,
        ]);
    }
}
