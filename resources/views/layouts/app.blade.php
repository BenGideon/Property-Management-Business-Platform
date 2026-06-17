<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-700">
    <div class="min-h-screen md:flex">
        <nav aria-label="Main navigation" class="bg-slate-900 text-slate-300 md:w-64">
            <div class="px-4 py-5 text-lg font-bold text-white">PropertyOps</div>
            <div class="space-y-1 px-3 pb-6">
                @php
                    $items = [
                        ['Dashboard', 'dashboard', '/dashboard'],
                        ['Properties', 'properties.*', '/properties'],
                        ['Buildings', 'buildings.*', '/buildings'],
                        ['Units', 'units.*', '/units'],
                        ['Residents', 'residents.*', '/residents'],
                        ['Leases', 'leases.*', '/leases'],
                        ['Work Orders', 'work-orders.*', '/work-orders'],
                        ['Payments', 'payments.*', '/payments'],
                        ['Vendors', 'vendors.*', '/vendors'],
                    ];
                @endphp
                @foreach ($items as [$label, $pattern, $href])
                    <a href="{{ url($href) }}" class="block rounded-lg px-3 py-2 text-sm font-medium touch-target {{ request()->routeIs($pattern) ? 'bg-slate-700 text-white' : 'hover:bg-slate-800' }}">{{ $label }}</a>
                @endforeach
                @role('super-admin|property-manager')
                    <div class="my-3 border-t border-slate-700"></div>
                    <a href="{{ route('users.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium touch-target {{ request()->routeIs('users.*') ? 'bg-slate-700 text-white' : 'hover:bg-slate-800' }}">Users</a>
                @endrole
            </div>
        </nav>
        <div class="min-w-0 flex-1">
            <header role="banner" class="border-b border-slate-200 bg-white">
                <div class="flex items-center justify-between px-6 py-4">
                    <h1 class="text-2xl font-bold text-slate-900">{{ $title ?? 'Dashboard' }}</h1>
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-md bg-white px-3 py-2 text-sm font-medium text-slate-700 ring-1 ring-slate-300 hover:bg-slate-50 focus:ring-2 focus:ring-blue-500 touch-target">Sign out</button>
                        </form>
                    @endauth
                </div>
            </header>
            <main class="p-6" role="main">
                <x-flash-message />
                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
    <x-confirm-modal />
</body>
</html>
