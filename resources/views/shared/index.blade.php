@extends('layouts.app')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <h2 class="text-lg font-semibold text-slate-900">{{ $heading }}</h2>
    @if ($createRoute)
        <a href="{{ $createRoute }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white touch-target">Create</a>
    @endif
</div>
@if ($records->count())
    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50"><tr>
                @foreach ($columns as $column)
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-600">{{ $column }}</th>
                @endforeach
                <th class="px-4 py-3"></th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($records as $record)
                    <tr>
                        @foreach ($fields as $field)
                            <td class="px-4 py-3 text-sm">{{ data_get($record, $field) instanceof \BackedEnum ? data_get($record, $field)->value : data_get($record, $field) }}</td>
                        @endforeach
                        <td class="px-4 py-3 text-right text-sm">
                            <a href="{{ route($routePrefix.'.show', $record) }}" class="text-blue-700">View</a>
                            <a href="{{ route($routePrefix.'.edit', $record) }}" class="ml-3 text-blue-700">Edit</a>
                            <button type="button" data-confirm-action="{{ route($routePrefix.'.destroy', $record) }}" data-confirm-name="{{ $record->name ?? $record->title ?? '#'.$record->id }}" class="ml-3 text-red-700">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $records->links() }}</div>
@else
    <x-empty-state :message="'No '.$heading.' yet'" :context="'Create the first record to get started.'" :cta-href="$createRoute" cta-text="Create" />
@endif
@endsection
