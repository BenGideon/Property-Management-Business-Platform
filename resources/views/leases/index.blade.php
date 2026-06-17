@extends('layouts.app')
@section('content')
<div class="mb-4 flex justify-between"><h2 class="text-lg font-semibold">Leases</h2><a href="{{ route('leases.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white">Create</a></div>
<div class="overflow-x-auto rounded-lg border bg-white"><table class="min-w-full divide-y divide-slate-200"><tbody>
@forelse($leases as $lease)<tr><td class="px-4 py-3">{{ $lease->resident?->full_name }}</td><td class="px-4 py-3">Unit {{ $lease->unit?->unit_number }}</td><td class="px-4 py-3"><x-status-badge :status="$lease->status" /></td><td class="px-4 py-3 text-right"><a href="{{ route('leases.show',$lease) }}" class="text-blue-700">View</a><form method="POST" action="{{ route('leases.terminate',$lease) }}" class="inline">@csrf<button class="ml-3 text-red-700">Terminate</button></form></td></tr>@empty<tr><td class="p-4"><x-empty-state message="No leases yet" /></td></tr>@endforelse
</tbody></table></div><div class="mt-4">{{ $leases->links() }}</div>
@endsection
