@props(['status'])
@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $classes = [
        'vacant' => 'bg-gray-100 text-gray-800',
        'occupied' => 'bg-green-100 text-green-800',
        'maintenance' => 'bg-yellow-100 text-yellow-800',
        'reserved' => 'bg-blue-100 text-blue-800',
        'emergency' => 'bg-red-100 text-red-800',
        'high' => 'bg-orange-100 text-orange-800',
        'medium' => 'bg-blue-100 text-blue-800',
        'low' => 'bg-gray-100 text-gray-800',
        'overdue' => 'bg-red-100 text-red-800',
        'partial' => 'bg-yellow-100 text-yellow-800',
        'paid' => 'bg-green-100 text-green-800',
        'pending' => 'bg-gray-100 text-gray-800',
        'active' => 'bg-green-100 text-green-800',
        'expired' => 'bg-gray-100 text-gray-800',
        'terminated' => 'bg-red-100 text-red-800',
        'submitted' => 'bg-gray-100 text-gray-800',
        'assigned' => 'bg-blue-100 text-blue-800',
        'in_progress' => 'bg-yellow-100 text-yellow-800',
        'completed' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800',
    ][$value] ?? 'bg-gray-100 text-gray-800';
@endphp
<span {{ $attributes->merge(['class' => "inline-flex rounded-full px-2 py-0.5 text-xs font-medium {$classes}"]) }}>{{ str($value)->replace('_', ' ')->title() }}</span>
