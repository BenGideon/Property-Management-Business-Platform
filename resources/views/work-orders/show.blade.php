@extends('layouts.app')
@section('content')
<div class="rounded-lg bg-white p-6 shadow-sm"><h2 class="text-lg font-semibold">{{ $workOrder->title }}</h2><p class="mt-2">{{ $workOrder->description }}</p><div class="mt-4 flex gap-2"><x-status-badge :status="$workOrder->priority" /><x-status-badge :status="$workOrder->status" /></div></div>
<div class="mt-6 rounded-lg bg-white p-6 shadow-sm"><h3 class="font-semibold">Comments</h3><div class="mt-4 max-h-96 space-y-3 overflow-y-auto">@foreach($workOrder->comments as $comment)<div class="rounded-md bg-slate-50 p-3 text-sm"><strong>{{ $comment->user->name }}</strong><p>{{ $comment->comment }}</p></div>@endforeach</div><form method="POST" action="{{ route('work-orders.comments.store',$workOrder) }}" class="mt-4">@csrf<textarea name="comment" maxlength="1000" class="w-full rounded-md border-slate-300"></textarea><button class="mt-2 rounded-md bg-blue-600 px-4 py-2 text-white">Add Comment</button></form></div>
@endsection
