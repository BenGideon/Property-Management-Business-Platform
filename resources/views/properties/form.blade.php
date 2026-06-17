@extends('layouts.app')
@section('content')
<form method="POST" action="{{ $property->exists ? route('properties.update', $property) : route('properties.store') }}" class="max-w-2xl rounded-lg bg-white p-6 shadow-sm space-y-4">
@csrf @if($property->exists) @method('PUT') @endif
@foreach(['name','address','city','state','zip','phone'] as $field)
<div><label class="block text-sm font-medium text-slate-700">{{ str($field)->title() }}</label><input name="{{ $field }}" value="{{ old($field, $property->$field) }}" class="mt-1 w-full rounded-md border-slate-300"></div>
@endforeach
<div><label class="block text-sm font-medium text-slate-700">Status</label><select name="status" class="mt-1 w-full rounded-md border-slate-300"><option value="active">Active</option><option value="inactive" @selected(old('status',$property->status)==='inactive')>Inactive</option></select></div>
<button class="rounded-md bg-blue-600 px-4 py-2 text-white touch-target">Save</button>
</form>
@endsection
