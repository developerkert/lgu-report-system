<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $role = $request->user()?->role;

            return match ($role) {
            'admin', 'supervisor' => redirect()->route('admin.dashboard'),
            'staff'               => redirect()->route('staff.work.index'),
            default               => redirect()->route('citizen.reports.index'),
        };

    }
}
