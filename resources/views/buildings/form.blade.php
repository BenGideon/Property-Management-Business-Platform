@extends('layouts.app')
@section('content')
<form method="POST" action="{{ $building->exists ? route('buildings.update', $building) : route('buildings.store') }}" class="max-w-2xl rounded-lg bg-white p-6 shadow-sm space-y-4">
@csrf @if($building->exists) @method('PUT') @endif
<div><label class="block text-sm font-medium">Property</label><select name="property_id" class="mt-1 w-full rounded-md border-slate-300">@foreach($properties as $property)<option value="{{ $property->id }}" @selected(old('property_id',$building->property_id)==$property->id)>{{ $property->name }}</option>@endforeach</select></div>
<div><label class="block text-sm font-medium">Name</label><input name="name" value="{{ old('name',$building->name) }}" class="mt-1 w-full rounded-md border-slate-300"></div>
<div><label class="block text-sm font-medium">Address</label><input name="address" value="{{ old('address',$building->address) }}" class="mt-1 w-full rounded-md border-slate-300"></div>
<div><label class="block text-sm font-medium">Status</label><select name="status" class="mt-1 w-full rounded-md border-slate-300"><option value="active">Active</option><option value="inactive" @selected(old('status',$building->status)==='inactive')>Inactive</option></select></div>
<button class="rounded-md bg-blue-600 px-4 py-2 text-white touch-target">Save</button>
</form>
@endsection
