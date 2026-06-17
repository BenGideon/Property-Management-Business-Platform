@extends('layouts.marketing', ['title' => 'Login - PropertyOps'])

@section('content')
<section class="min-h-[calc(100vh-73px)] bg-gradient-to-br from-lagoon-50 via-white to-coral-50 px-4 py-10 sm:px-6 lg:px-8">
    <div class="mx-auto grid max-w-6xl overflow-hidden rounded-lg border border-white/80 bg-white shadow-2xl shadow-teal-950/10 lg:grid-cols-[1fr_0.9fr]">
        <div class="relative hidden min-h-[650px] overflow-hidden lg:block">
            <img src="{{ asset('images/property-hero.png') }}" alt="Property management operations" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-900/20 to-transparent"></div>
            <div class="absolute bottom-0 p-10 text-white">
                <p class="text-sm font-bold uppercase text-teal-100">Welcome back</p>
                <h1 class="mt-3 text-4xl font-extrabold">Run the day from one calm dashboard.</h1>
                <p class="mt-4 max-w-md text-sm leading-6 text-slate-100">Open urgent work orders, overdue accounts, leases, vendors, and resident requests from the same operations hub.</p>
            </div>
        </div>
        <div class="flex items-center p-6 sm:p-10">
            <div class="w-full">
                <div class="mb-8 flex items-center justify-between">
                    <button type="button" onclick="history.back()" class="rounded-md border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Back</button>
                    <a href="{{ route('home') }}" class="rounded-md bg-lagoon-600 px-3 py-2 text-sm font-semibold text-white hover:bg-lagoon-700">Home</a>
                </div>
                <p class="text-sm font-bold uppercase text-coral-600">Secure access</p>
                <h2 class="mt-2 text-4xl font-extrabold text-slate-950">Login</h2>
                <p class="mt-3 text-sm text-slate-500">Use `Ben@gmail.com` and `789456` for the local demo.</p>
                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Email</label>
                        <input name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border-slate-300 px-4 py-3 focus:border-lagoon-600 focus:ring-lagoon-600" required autofocus>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Password</label>
                        <div class="relative mt-1">
                            <input id="login-password" name="password" type="password" class="w-full rounded-md border-slate-300 px-4 py-3 pr-16 focus:border-lagoon-600 focus:ring-lagoon-600" required>
                            <button type="button" data-password-toggle="#login-password" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-3 py-1 text-sm font-semibold text-lagoon-700 hover:bg-lagoon-50">Show</button>
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-600"><input name="remember" type="checkbox" class="rounded border-slate-300 text-lagoon-600 focus:ring-lagoon-600"> Remember me</label>
                    <button class="w-full rounded-md bg-slate-950 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-slate-950/20 hover:bg-slate-800">Enter Dashboard</button>
                </form>
                <p class="mt-6 text-center text-sm text-slate-500">New here? <a href="{{ route('register') }}" class="font-bold text-coral-600 hover:text-coral-700">Create an account</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
