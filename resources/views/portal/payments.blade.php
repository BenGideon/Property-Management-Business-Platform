@extends('layouts.portal')
@section('content')
<div class="rounded-lg bg-white p-6 shadow-sm"><h1 class="font-semibold">Payments</h1>@foreach($payments ?? [] as $payment)<div class="border-b py-2 text-sm">${{ number_format($payment->amount_paid / 100, 2) }} <x-status-badge :status="$payment->status" /></div>@endforeach</div>
@endsection
