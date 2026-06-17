@extends('layouts.portal')
@section('content')
<form method="POST" action="{{ route('portal.service-requests.store') }}" class="rounded-lg bg-white p-6 shadow-sm space-y-4">@csrf
<h1 class="font-semibold">Submit Service Request</h1>
<div><label class="block text-sm font-medium">Title</label><input name="title" class="mt-1 w-full rounded-md border-slate-300"></div>
<div><label class="block text-sm font-medium">Description</label><textarea name="description" class="mt-1 w-full rounded-md border-slate-300"></textarea></div>
<div><label class="block text-sm font-medium">Priority</label><select name="priority" class="mt-1 w-full rounded-md border-slate-300"><option value="low">Low</option><option value="medium">Medium</option><option value="high">High</option><option value="emergency">Emergency</option></select></div>
<button class="rounded-md bg-blue-600 px-4 py-2 text-white">Submit</button>
</form>
<div class="mt-4 rounded-lg bg-white p-6 shadow-sm">@foreach($workOrders ?? [] as $workOrder)<div class="border-b py-2">{{ $workOrder->title }} <x-status-badge :status="$workOrder->status" /></div>@endforeach</div>
@endsection
