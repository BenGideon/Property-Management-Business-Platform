<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Enums\UnitStatus;
use App\Enums\WorkOrderStatus;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\Unit;
use App\Models\WorkOrder;
use Carbon\Carbon;

class ReportingService
{
    public function dashboardSummary(): array
    {
        return [
            'total_residents' => Resident::count(),
            'occupied_units' => Unit::where('status', UnitStatus::Occupied)->count(),
            'vacant_units' => Unit::where('status', UnitStatus::Vacant)->count(),
            'open_work_orders' => WorkOrder::whereNotIn('status', [WorkOrderStatus::Completed, WorkOrderStatus::Cancelled])->count(),
            'overdue_payments' => Payment::where('status', PaymentStatus::Overdue)->count(),
            'monthly_revenue' => Payment::whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount_paid'),
        ];
    }

    public function occupancySummary(): array
    {
        return Unit::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();
    }

    public function revenueSummary(Carbon $from, Carbon $to): array
    {
        return Payment::query()
            ->whereBetween('paid_at', [$from, $to])
            ->selectRaw("FORMAT(paid_at, 'yyyy-MM') as month, sum(amount_paid) as total")
            ->groupByRaw("FORMAT(paid_at, 'yyyy-MM')")
            ->orderBy('month')
            ->pluck('total', 'month')
            ->all();
    }

    public function workOrderMetrics(): array
    {
        return WorkOrder::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();
    }

    public function needsAttention(): array
    {
        return [
            'emergency_work_orders' => WorkOrder::with(['unit', 'resident'])
                ->where('priority', 'emergency')
                ->whereNotIn('status', [WorkOrderStatus::Completed, WorkOrderStatus::Cancelled])
                ->latest()
                ->limit(5)
                ->get(),
            'overdue_payments' => Payment::with(['resident', 'lease'])
                ->where('status', PaymentStatus::Overdue)
                ->latest('due_date')
                ->limit(5)
                ->get(),
        ];
    }
}
