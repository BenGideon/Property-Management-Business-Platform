@extends('layouts.app')
@section('content')
<div class="mb-4 flex justify-between"><h2 class="text-lg font-semibold">Users</h2><a href="{{ route('users.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white">Create</a></div>
<div class="overflow-x-auto rounded-lg border bg-white"><table class="min-w-full divide-y divide-slate-200"><tbody>
@foreach($users as $user)<tr><td class="px-4 py-3">{{ $user->name }}</td><td class="px-4 py-3">{{ $user->email }}</td><td class="px-4 py-3">{{ $user->roles->pluck('name')->join(', ') }}</td></tr>@endforeach
</tbody></table></div><div class="mt-4">{{ $users->links() }}</div>
@endsection
