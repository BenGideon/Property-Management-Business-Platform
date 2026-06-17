<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportingService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function finance(ReportingService $reporting): JsonResponse
    {
        return response()->json(['data' => $reporting->revenueSummary(Carbon::now()->subMonths(11)->startOfMonth(), Carbon::now()->endOfMonth())]);
    }

    public function occupancy(ReportingService $reporting): JsonResponse
    {
        return response()->json(['data' => $reporting->occupancySummary()]);
    }
}
