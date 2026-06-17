@extends('layouts.app')
@section('content')
<div class="mb-4 flex justify-between"><h2 class="text-lg font-semibold">Payments</h2><a href="{{ route('payments.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white">Record</a></div>
<div class="overflow-x-auto rounded-lg border bg-white"><table class="min-w-full divide-y divide-slate-200"><tbody>
@forelse($payments as $payment)<tr><td class="px-4 py-3">{{ $payment->resident?->full_name }}</td><td class="px-4 py-3">${{ number_format($payment->amount_paid / 100, 2) }} / ${{ number_format($payment->amount_due / 100, 2) }}</td><td class="px-4 py-3"><x-status-badge :status="$payment->status" /></td><td class="px-4 py-3 text-right"><a href="{{ route('payments.show',$payment) }}" class="text-blue-700">View</a></td></tr>@empty<tr><td class="p-4"><x-empty-state message="No payments yet" /></td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $payments->links() }}</div>
@endsection
