@extends('layouts.marketing', ['title' => 'About PropertyOps'])

@section('content')
<section class="bg-gradient-to-br from-lagoon-900 via-slate-900 to-coral-700 px-4 py-20 text-white sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-teal-100 hover:text-white">Back Home</a>
        <h1 class="mt-6 max-w-3xl text-5xl font-extrabold">A realistic operating system for property teams.</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-teal-50">PropertyOps was designed to feel like software a leasing office, maintenance coordinator, and property manager could use every day.</p>
    </div>
</section>
<section class="bg-white py-16">
    <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
        @foreach ([
            ['Service-first architecture', 'Controllers stay thin while lease, work order, payment, and reporting rules live in testable services.'],
            ['Role-aware workflows', 'Super admins, managers, staff, technicians, and residents each get the access shape they need.'],
            ['Portfolio-ready realism', 'Seeded data, REST resources, policies, charts, and audit logs show practical Laravel range.'],
        ] as [$title, $copy])
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-6">
                <h2 class="text-xl font-bold text-slate-950">{{ $title }}</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $copy }}</p>
            </div>
        @endforeach
    </div>
</section>
@endsection
