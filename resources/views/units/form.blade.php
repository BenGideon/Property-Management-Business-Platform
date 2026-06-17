@extends('layouts.app')
@section('content')
<form method="POST" action="{{ $unit->exists ? route('units.update', $unit) : route('units.store') }}" class="max-w-2xl rounded-lg bg-white p-6 shadow-sm space-y-4">
@csrf @if($unit->exists) @method('PUT') @endif
<div><label class="block text-sm font-medium">Property</label><select name="property_id" class="mt-1 w-full rounded-md border-slate-300">@foreach($properties as $property)<option value="{{ $property->id }}" @selected(old('property_id',$unit->property_id)==$property->id)>{{ $property->name }}</option>@endforeach</select></div>
<div><label class="block text-sm font-medium">Building</label><select name="building_id" class="mt-1 w-full rounded-md border-slate-300">@foreach($buildings as $building)<option value="{{ $building->id }}" @selected(old('building_id',$unit->building_id)==$building->id)>{{ $building->name }}</option>@endforeach</select></div>
@foreach(['unit_number','bedrooms','bathrooms','rent_amount'] as $field)<div><label class="block text-sm font-medium">{{ str($field)->replace('_',' ')->title() }}</label><input name="{{ $field }}" value="{{ old($field,$unit->$field) }}" class="mt-1 w-full rounded-md border-slate-300"></div>@endforeach
<div><label class="block text-sm font-medium">Status</label><select name="status" class="mt-1 w-full rounded-md border-slate-300">@foreach($statuses as $status)<option value="{{ $status->value }}" @selected(old('status',$unit->status?->value)===$status->value)>{{ str($status->value)->title() }}</option>@endforeach</select></div>
<button class="rounded-md bg-blue-600 px-4 py-2 text-white touch-target">Save</button>
</form>
@endsection
