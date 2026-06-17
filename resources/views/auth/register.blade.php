@extends('layouts.marketing', ['title' => 'Register - PropertyOps'])

@section('content')
<section class="min-h-[calc(100vh-73px)] bg-gradient-to-br from-coral-50 via-white to-lagoon-50 px-4 py-10 sm:px-6 lg:px-8">
    <div class="mx-auto grid max-w-6xl overflow-hidden rounded-lg border border-white/80 bg-white shadow-2xl shadow-coral-950/10 lg:grid-cols-[0.9fr_1fr]">
        <div class="flex items-center p-6 sm:p-10">
            <div class="w-full">
                <div class="mb-8 flex items-center justify-between">
                    <button type="button" onclick="history.back()" class="rounded-md border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Back</button>
                    <a href="{{ route('home') }}" class="rounded-md bg-lagoon-600 px-3 py-2 text-sm font-semibold text-white hover:bg-lagoon-700">Home</a>
                </div>
                <p class="text-sm font-bold uppercase text-lagoon-700">Start the demo</p>
                <h2 class="mt-2 text-4xl font-extrabold text-slate-950">Create account</h2>
                <p class="mt-3 text-sm text-slate-500">New accounts default to the resident role for safe portal access.</p>
                <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Name</label>
                        <input name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-md border-slate-300 px-4 py-3 focus:border-lagoon-600 focus:ring-lagoon-600" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Email</label>
                        <input name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border-slate-300 px-4 py-3 focus:border-lagoon-600 focus:ring-lagoon-600" required>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Password</label>
                            <input id="register-password" name="password" type="password" class="mt-1 w-full rounded-md border-slate-300 px-4 py-3 focus:border-lagoon-600 focus:ring-lagoon-600" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">Confirm</label>
                            <input name="password_confirmation" type="password" class="mt-1 w-full rounded-md border-slate-300 px-4 py-3 focus:border-lagoon-600 focus:ring-lagoon-600" required>
                        </div>
                    </div>
                    <button type="button" data-password-toggle="#register-password" class="rounded-md border border-lagoon-100 px-3 py-2 text-sm font-semibold text-lagoon-700 hover:bg-lagoon-50">Show</button>
                    <button class="w-full rounded-md bg-coral-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-coral-950/20 hover:bg-coral-700">Create Account</button>
                </form>
                <p class="mt-6 text-center text-sm text-slate-500">Already have access? <a href="{{ route('login') }}" class="font-bold text-lagoon-700 hover:text-lagoon-900">Login</a></p>
            </div>
        </div>
        <div class="relative hidden min-h-[650px] overflow-hidden lg:block">
            <img src="{{ asset('images/property-hero.png') }}" alt="Property management leasing workspace" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/85 via-lagoon-900/25 to-transparent"></div>
            <div class="absolute bottom-0 p-10 text-white">
                <p class="text-sm font-bold uppercase text-coral-100">Resident portal ready</p>
                <h1 class="mt-3 text-4xl font-extrabold">Payments, leases, and service requests in one place.</h1>
            </div>
        </div>
    </div>
</section>
@endsection
