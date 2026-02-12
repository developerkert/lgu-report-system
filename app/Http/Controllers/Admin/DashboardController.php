<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'       => Report::count(),
            'open'        => Report::whereIn('status', ['submitted','assigned','in_progress','reopened'])->count(),
            'resolved'    => Report::where('status', 'resolved')->count(),
            'closed'      => Report::where('status', 'closed')->count(),
            'today'       => Report::whereDate('created_at', now()->toDateString())->count(),
        ];

        $recentReports = Report::with(['category','office'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentReports'));
    }
}
