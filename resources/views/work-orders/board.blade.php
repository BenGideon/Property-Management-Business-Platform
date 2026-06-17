@extends('layouts.app')
@section('content')
<div class="overflow-x-auto"><div class="grid min-w-[1120px] grid-cols-4 gap-4">
@foreach(['submitted','assigned','in_progress','completed'] as $status)
<section class="rounded-lg bg-slate-100 p-3" data-status="{{ $status }}"><h2 class="mb-3 font-semibold">{{ str($status)->replace('_',' ')->title() }}</h2>
@foreach(($columns[$status] ?? collect()) as $workOrder)<article draggable="true" data-id="{{ $workOrder->id }}" class="mb-3 rounded-lg border border-slate-200 bg-white p-3 shadow-sm"><p class="line-clamp-2 text-sm font-medium">{{ $workOrder->title }}</p><p class="text-xs text-slate-500">Unit {{ $workOrder->unit?->unit_number }}</p><x-status-badge :status="$workOrder->priority" /></article>@endforeach
</section>
@endforeach
</div></div>
<script>
document.addEventListener('DOMContentLoaded', () => {
let dragged; document.querySelectorAll('[draggable=true]').forEach(card => card.addEventListener('dragstart', () => dragged = card));
document.querySelectorAll('[data-status]').forEach(col => { col.addEventListener('dragover', e => e.preventDefault()); col.addEventListener('drop', async () => { if (!dragged) return; const original = dragged.parentElement; col.appendChild(dragged); const res = await fetch(`/api/work-orders/${dragged.dataset.id}/status`, {method:'PATCH', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content}, body:JSON.stringify({status:col.dataset.status})}); if(!res.ok) original.appendChild(dragged); }); });
});
</script>
@endsection
