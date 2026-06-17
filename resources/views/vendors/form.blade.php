@extends('layouts.app')
@section('content')
<form method="POST" action="{{ $vendor->exists ? route('vendors.update', $vendor) : route('vendors.store') }}" class="max-w-2xl rounded-lg bg-white p-6 shadow-sm space-y-4">@csrf @if($vendor->exists) @method('PUT') @endif
@foreach(['name','category','email','phone'] as $field)<div><label class="block text-sm font-medium">{{ str($field)->title() }}</label><input name="{{ $field }}" value="{{ old($field,$vendor->$field) }}" class="mt-1 w-full rounded-md border-slate-300"></div>@endforeach
<div><label class="block text-sm font-medium">Status</label><select name="status" class="mt-1 w-full rounded-md border-slate-300"><option value="active">Active</option><option value="inactive" @selected(old('status',$vendor->status)==='inactive')>Inactive</option></select></div>
<button class="rounded-md bg-blue-600 px-4 py-2 text-white">Save</button>
</form>
@endsection
