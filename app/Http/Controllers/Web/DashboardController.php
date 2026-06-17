<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReportingService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(ReportingService $reporting): View
    {
        return view('dashboard', [
            'summary' => $reporting->dashboardSummary(),
            'attention' => $reporting->needsAttention(),
        ]);
    }
}
