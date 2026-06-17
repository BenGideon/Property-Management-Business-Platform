@extends('layouts.app')
@section('content')
<form method="POST" action="{{ $workOrder->exists ? route('work-orders.update', $workOrder) : route('work-orders.store') }}" class="max-w-2xl rounded-lg bg-white p-6 shadow-sm space-y-4">@csrf @if($workOrder->exists) @method('PUT') @endif
<div><label class="block text-sm font-medium">Resident</label><select name="resident_id" class="mt-1 w-full rounded-md border-slate-300">@foreach($residents as $resident)<option value="{{ $resident->id }}" @selected(old('resident_id',$workOrder->resident_id)==$resident->id)>{{ $resident->full_name }}</option>@endforeach</select></div>
<div><label class="block text-sm font-medium">Unit</label><select name="unit_id" class="mt-1 w-full rounded-md border-slate-300">@foreach($units as $unit)<option value="{{ $unit->id }}" @selected(old('unit_id',$workOrder->unit_id)==$unit->id)>Unit {{ $unit->unit_number }}</option>@endforeach</select></div>
<div><label class="block text-sm font-medium">Vendor</label><select name="assigned_vendor_id" class="mt-1 w-full rounded-md border-slate-300"><option value="">Unassigned</option>@foreach($vendors as $vendor)<option value="{{ $vendor->id }}" @selected(old('assigned_vendor_id',$workOrder->assigned_vendor_id)==$vendor->id)>{{ $vendor->name }}</option>@endforeach</select></div>
<div><label class="block text-sm font-medium">Title</label><input name="title" value="{{ old('title',$workOrder->title) }}" class="mt-1 w-full rounded-md border-slate-300"></div>
<div><label class="block text-sm font-medium">Description</label><textarea name="description" class="mt-1 w-full rounded-md border-slate-300">{{ old('description',$workOrder->description) }}</textarea></div>
<div><label class="block text-sm font-medium">Priority</label><select name="priority" class="mt-1 w-full rounded-md border-slate-300">@foreach($priorities as $priority)<option value="{{ $priority->value }}" @selected(old('priority',$workOrder->priority?->value)===$priority->value)>{{ str($priority->value)->title() }}</option>@endforeach</select></div>
<button class="rounded-md bg-blue-600 px-4 py-2 text-white">Save</button>
</form>
@endsection
