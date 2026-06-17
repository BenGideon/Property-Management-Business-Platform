@extends('layouts.app')

@section('content')
<section class="mb-8 rounded-lg border border-slate-200 bg-white p-6">
    <h2 class="text-lg font-semibold text-slate-900">Needs Attention</h2>
    <div class="mt-4 grid gap-3 lg:grid-cols-2">
        @forelse ($attention['emergency_work_orders'] as $workOrder)
            <a href="{{ route('work-orders.show', $workOrder) }}" class="rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-900">{{ $workOrder->title }}</a>
        @empty
            <div class="rounded-md border border-green-200 bg-green-50 p-3 text-sm text-green-800">No urgent work orders.</div>
        @endforelse
        @forelse ($attention['overdue_payments'] as $payment)
            <a href="{{ route('payments.show', $payment) }}" class="rounded-md border border-orange-200 bg-orange-50 p-3 text-sm text-orange-900">{{ $payment->resident->full_name }} owes ${{ number_format($payment->amount_due / 100, 2) }}</a>
        @empty
            <div class="rounded-md border border-green-200 bg-green-50 p-3 text-sm text-green-800">No overdue payments.</div>
        @endforelse
    </div>
</section>
<section class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($summary as $label => $value)
        <div class="rounded-lg border border-slate-200 bg-white p-6 {{ $label === 'overdue_payments' && $value > 0 ? 'text-red-700' : '' }}">
            <p class="text-sm font-medium text-slate-500">{{ str($label)->replace('_', ' ')->title() }}</p>
            <p class="mt-2 text-3xl font-bold">{{ str_contains($label, 'revenue') ? '$'.number_format($value / 100, 2) : $value }}</p>
        </div>
    @endforeach
</section>
<section class="grid gap-4 lg:grid-cols-2">
    <div class="rounded-lg border border-slate-200 bg-white p-6"><canvas id="revenueChart"></canvas></div>
    <div class="rounded-lg border border-slate-200 bg-white p-6"><canvas id="occupancyChart"></canvas></div>
</section>
<script>
document.addEventListener('DOMContentLoaded', async () => {
    if (!window.Chart) return;
    const finance = await fetch('/api/dashboard/finance', {headers: {'Accept': 'application/json'}}).then(r => r.ok ? r.json() : {data: {}});
    const occupancy = await fetch('/api/dashboard/occupancy', {headers: {'Accept': 'application/json'}}).then(r => r.ok ? r.json() : {data: {}});
    new Chart(document.getElementById('revenueChart'), {type: 'bar', data: {labels: Object.keys(finance.data), datasets: [{label: 'Revenue', data: Object.values(finance.data), backgroundColor: '#3b82f6'}]}});
    new Chart(document.getElementById('occupancyChart'), {type: 'pie', data: {labels: Object.keys(occupancy.data), datasets: [{data: Object.values(occupancy.data), backgroundColor: ['#22c55e', '#94a3b8', '#eab308', '#3b82f6']}]}});
});
</script>
@endsection
