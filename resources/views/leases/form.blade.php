@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('leases.store') }}" class="max-w-2xl rounded-lg bg-white p-6 shadow-sm space-y-4">@csrf
<div><label class="block text-sm font-medium">Resident</label><select name="resident_id" class="mt-1 w-full rounded-md border-slate-300">@foreach($residents as $resident)<option value="{{ $resident->id }}">{{ $resident->full_name }}</option>@endforeach</select></div>
<div><label class="block text-sm font-medium">Unit</label><select name="unit_id" class="mt-1 w-full rounded-md border-slate-300">@foreach($units as $unit)<option value="{{ $unit->id }}">Unit {{ $unit->unit_number }}</option>@endforeach</select></div>
@foreach(['lease_start','lease_end','monthly_rent','deposit_amount'] as $field)<div><label class="block text-sm font-medium">{{ str($field)->replace('_',' ')->title() }}</label><input name="{{ $field }}" class="mt-1 w-full rounded-md border-slate-300"></div>@endforeach
<button class="rounded-md bg-blue-600 px-4 py-2 text-white">Save</button>
</form>
@endsection
