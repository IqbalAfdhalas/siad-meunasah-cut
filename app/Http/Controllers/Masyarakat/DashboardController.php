<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Dashboard untuk peran Masyarakat (warga).
 * Shell/ringkasan & navigasi akan dilengkapi pada task "Shell Dashboard" (FR-17 versi warga).
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        return view('masyarakat.dashboard');
    }
}
