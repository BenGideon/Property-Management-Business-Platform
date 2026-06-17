@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('users.store') }}" class="max-w-2xl rounded-lg bg-white p-6 shadow-sm space-y-4">@csrf
@foreach(['name','email','password','password_confirmation'] as $field)<div><label class="block text-sm font-medium">{{ str($field)->replace('_',' ')->title() }}</label><input name="{{ $field }}" type="{{ str_contains($field,'password') ? 'password' : 'text' }}" class="mt-1 w-full rounded-md border-slate-300"></div>@endforeach
<div><label class="block text-sm font-medium">Role</label><select name="role" class="mt-1 w-full rounded-md border-slate-300">@foreach($roles as $role)<option value="{{ $role->name }}">{{ $role->name }}</option>@endforeach</select></div>
<button class="rounded-md bg-blue-600 px-4 py-2 text-white">Save</button>
</form>
@endsection
