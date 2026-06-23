<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Dashboard untuk peran Admin Desa (Sekretaris Desa).
 * Ringkasan antrian kerja & navigasi menu admin dilengkapi pada task "Shell Dashboard" (FR-17).
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard');
    }
}
