@extends('layouts.app')

@section('content')
    <div class="rounded-lg bg-white p-8 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">Property Management Business Platform</h2>
        <p class="mt-2 text-sm text-slate-600">A Laravel, SQL Server, Blade, and REST API portfolio application.</p>
        <div class="mt-6 flex gap-3">
            <a href="{{ route('login') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white">Login</a>
            <a href="{{ route('register') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Register</a>
        </div>
    </div>
@endsection
