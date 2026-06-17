@extends('layouts.marketing', ['title' => 'PropertyOps'])

@section('content')
<section class="relative isolate min-h-[84vh] overflow-hidden">
    <img src="{{ asset('images/property-hero.png') }}" alt="Modern property management operations" class="absolute inset-0 h-full w-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-slate-900/58 to-teal-900/10"></div>
    <div class="relative mx-auto flex min-h-[84vh] max-w-7xl items-center px-4 py-20 sm:px-6 lg:px-8">
        <div class="max-w-3xl text-white">
            <p class="mb-4 inline-flex rounded-full border border-white/25 bg-white/10 px-3 py-1 text-sm font-semibold backdrop-blur">Laravel portfolio platform</p>
            <h1 class="text-5xl font-extrabold leading-tight sm:text-6xl">PropertyOps</h1>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-teal-50">A colorful property management business system for leases, residents, work orders, payments, vendors, reporting, and resident service.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="rounded-md bg-coral-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-coral-950/20 hover:bg-coral-700">Open Dashboard</a>
                <a href="{{ route('about') }}" class="rounded-md border border-white/40 bg-white/10 px-5 py-3 text-sm font-bold text-white backdrop-blur hover:bg-white/20">Explore Platform</a>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-14">
    <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 md:grid-cols-3 lg:px-8">
        @foreach ([['60', 'Units tracked'], ['25', 'Active leases'], ['40', 'Work orders']] as [$value, $label])
            <div class="rounded-lg border border-slate-200 bg-gradient-to-br from-white to-lagoon-50 p-6 shadow-sm">
                <p class="text-4xl font-extrabold text-lagoon-700">{{ $value }}</p>
                <p class="mt-2 text-sm font-semibold text-slate-600">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="bg-[#f7fbfb] py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 max-w-2xl">
            <h2 class="text-3xl font-extrabold text-slate-950">Everything a property team touches</h2>
            <p class="mt-3 text-slate-600">Built as a full-stack Laravel product, with web workflows and API surfaces sharing the same service layer.</p>
        </div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Leasing', 'Move residents in, mark units occupied, and terminate leases cleanly.'],
                ['Maintenance', 'Track service tickets from submitted to completed with assignment history.'],
                ['Payments', 'Record balances, partial payments, overdue accounts, and resident history.'],
                ['Reporting', 'See occupancy, revenue, overdue payments, and urgent work in one dashboard.'],
            ] as [$title, $copy])
                <article class="group rounded-lg border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-lagoon-200 hover:shadow-lg">
                    <div class="mb-5 h-2 w-16 rounded-full bg-gradient-to-r from-coral-500 to-lagoon-600"></div>
                    <h3 class="font-bold text-slate-950">{{ $title }}</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $copy }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
