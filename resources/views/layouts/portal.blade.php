<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Resident Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-700">
    <header class="border-b border-slate-200 bg-white">
        <nav aria-label="Resident navigation" class="mx-auto flex max-w-3xl items-center justify-between px-4 py-4">
            <div class="font-bold text-slate-900">Resident Portal</div>
            <div class="flex gap-3 text-sm">
                <a href="{{ route('portal.dashboard') }}">My Dashboard</a>
                <a href="{{ route('portal.lease') }}">My Lease</a>
                <a href="{{ route('portal.payments') }}">Payments</a>
                <a href="{{ route('portal.service-requests.index') }}">Service Requests</a>
            </div>
        </nav>
    </header>
    <main class="mx-auto max-w-3xl p-4">
        <x-flash-message />
        @yield('content')
    </main>
</body>
</html>
