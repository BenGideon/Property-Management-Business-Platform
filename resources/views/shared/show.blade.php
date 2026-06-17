@extends('layouts.app')

@section('content')
<div class="rounded-lg border border-slate-200 bg-white p-6">
    <h2 class="text-lg font-semibold text-slate-900">{{ $heading }}</h2>
    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
        @foreach ($fields as $label => $value)
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-500">{{ $label }}</dt>
                <dd class="mt-1 text-sm">{{ $value instanceof \BackedEnum ? $value->value : $value }}</dd>
            </div>
        @endforeach
    </dl>
</div>
@endsection
