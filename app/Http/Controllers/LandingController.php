<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total_reports' => 0,
            'open_reports' => 0,
            'resolved_reports' => 0,
            'today_reports' => 0,
        ];

        $categories = collect();

        // Safe fallback even if tables are not yet migrated
        try {
            $stats['total_reports'] = Report::count();
            $stats['open_reports'] = Report::whereIn('status', ['submitted', 'assigned', 'in_progress', 'reopened'])->count();
            $stats['resolved_reports'] = Report::whereIn('status', ['resolved', 'closed'])->count();
            $stats['today_reports'] = Report::whereDate('created_at', now()->toDateString())->count();

            $categories = Category::orderBy('name')->take(8)->get();
        } catch (\Throwable $e) {
            // keep defaults
        }

        return view('welcome', compact('stats', 'categories'));
    }
}
