<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7fbfb] font-sans text-slate-800">
    <header class="sticky top-0 z-40 border-b border-white/40 bg-white/80 shadow-sm shadow-teal-900/5 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8" aria-label="Public navigation">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-extrabold text-slate-950">
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-teal-600 text-sm font-bold text-white">PO</span>
                PropertyOps
            </a>
            <div class="hidden items-center gap-6 text-sm font-semibold text-slate-700 md:flex">
                <a class="hover:text-teal-700" href="{{ route('home') }}">Home</a>
                <a class="hover:text-teal-700" href="{{ route('about') }}">About</a>
                <a class="hover:text-teal-700" href="{{ route('contact') }}">Contact</a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Login</a>
                <a href="{{ route('register') }}" class="rounded-md bg-coral-600 px-3 py-2 text-sm font-semibold text-white shadow-sm shadow-coral-600/20 hover:bg-coral-700">Register</a>
            </div>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-8 text-sm text-slate-500 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <p>PropertyOps property management platform</p>
            <div class="flex gap-4">
                <a href="{{ route('about') }}" class="hover:text-teal-700">About</a>
                <a href="{{ route('contact') }}" class="hover:text-teal-700">Contact</a>
                <a href="{{ route('login') }}" class="hover:text-teal-700">Login</a>
            </div>
        </div>
    </footer>
</body>
</html>
