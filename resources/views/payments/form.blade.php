@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('payments.store') }}" class="max-w-2xl rounded-lg bg-white p-6 shadow-sm space-y-4">@csrf
<div><label class="block text-sm font-medium">Resident</label><select name="resident_id" class="mt-1 w-full rounded-md border-slate-300">@foreach($residents as $resident)<option value="{{ $resident->id }}">{{ $resident->full_name }}</option>@endforeach</select></div>
<div><label class="block text-sm font-medium">Lease</label><select name="lease_id" class="mt-1 w-full rounded-md border-slate-300">@foreach($leases as $lease)<option value="{{ $lease->id }}">Lease #{{ $lease->id }}</option>@endforeach</select></div>
@foreach(['amount_due','amount_paid','due_date','memo'] as $field)<div><label class="block text-sm font-medium">{{ str($field)->replace('_',' ')->title() }}</label><input name="{{ $field }}" class="mt-1 w-full rounded-md border-slate-300"></div>@endforeach
<button class="rounded-md bg-blue-600 px-4 py-2 text-white">Save</button>
</form>
@endsection
