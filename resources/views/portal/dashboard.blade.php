@extends('layouts.portal')
@section('content')
<section class="rounded-lg border p-6 {{ $nextPayment?->status?->value === 'overdue' ? 'border-red-200 bg-red-50' : 'border-green-200 bg-green-50' }}">
    <p class="text-sm font-medium">{{ $nextPayment?->status?->value === 'overdue' ? 'ACTION REQUIRED' : 'Balance' }}</p>
    <p class="mt-2 text-3xl font-bold">${{ number_format($balance / 100, 2) }}</p>
    <p class="text-sm">Next due: {{ $nextPayment?->due_date?->toFormattedDateString() ?? 'None' }}</p>
</section>
<section class="mt-4 rounded-lg border bg-white p-6"><h2 class="font-semibold">Lease</h2><p class="mt-2 text-sm">{{ $lease ? 'Unit '.$lease->unit?->unit_number.' through '.$lease->lease_end?->toFormattedDateString() : 'No active lease.' }}</p></section>
@endsection
