@extends('layouts.portal')
@section('content')
<div class="rounded-lg bg-white p-6 shadow-sm"><h1 class="font-semibold">My Lease</h1><p class="mt-2">{{ $lease ? 'Unit '.$lease->unit?->unit_number.' at '.$lease->unit?->property?->name : 'No lease found.' }}</p></div>
@endsection
