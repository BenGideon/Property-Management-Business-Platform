@extends('layouts.app')
@section('content')
<form method="POST" action="{{ $resident->exists ? route('residents.update', $resident) : route('residents.store') }}" class="max-w-2xl rounded-lg bg-white p-6 shadow-sm space-y-4">
@csrf @if($resident->exists) @method('PUT') @endif
<div><label class="block text-sm font-medium">User</label><select name="user_id" class="mt-1 w-full rounded-md border-slate-300"><option value="">None</option>@foreach($users as $user)<option value="{{ $user->id }}" @selected(old('user_id',$resident->user_id)==$user->id)>{{ $user->name }}</option>@endforeach</select></div>
@foreach(['first_name','last_name','email','phone','emergency_contact'] as $field)<div><label class="block text-sm font-medium">{{ str($field)->replace('_',' ')->title() }}</label><input name="{{ $field }}" value="{{ old($field,$resident->$field) }}" class="mt-1 w-full rounded-md border-slate-300"></div>@endforeach
<button class="rounded-md bg-blue-600 px-4 py-2 text-white touch-target">Save</button>
</form>
@endsection
