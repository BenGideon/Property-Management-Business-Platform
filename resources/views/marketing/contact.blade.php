@extends('layouts.marketing', ['title' => 'Contact PropertyOps'])

@section('content')
<section class="bg-[#f7fbfb] py-16">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.8fr_1.2fr] lg:px-8">
        <div>
            <a href="{{ route('home') }}" class="text-sm font-semibold text-lagoon-700 hover:text-lagoon-900">Back Home</a>
            <h1 class="mt-6 text-5xl font-extrabold text-slate-950">Contact</h1>
            <p class="mt-4 text-slate-600">Use this page as a polished portfolio contact surface for demos, client conversations, or employer walkthroughs.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <button data-contact-fill="Schedule a product walkthrough" class="rounded-md bg-lagoon-600 px-4 py-2 text-sm font-semibold text-white">Walkthrough</button>
                <button data-contact-fill="Discuss Laravel development work" class="rounded-md bg-coral-600 px-4 py-2 text-sm font-semibold text-white">Laravel Work</button>
            </div>
        </div>
        <form class="rounded-lg border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/70">
            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="block text-sm font-semibold text-slate-700">Name</label><input class="mt-1 w-full rounded-md border-slate-300 focus:border-lagoon-600 focus:ring-lagoon-600"></div>
                <div><label class="block text-sm font-semibold text-slate-700">Email</label><input type="email" class="mt-1 w-full rounded-md border-slate-300 focus:border-lagoon-600 focus:ring-lagoon-600"></div>
            </div>
            <div class="mt-4"><label class="block text-sm font-semibold text-slate-700">Subject</label><input id="contact-subject" class="mt-1 w-full rounded-md border-slate-300 focus:border-lagoon-600 focus:ring-lagoon-600"></div>
            <div class="mt-4"><label class="block text-sm font-semibold text-slate-700">Message</label><textarea rows="5" class="mt-1 w-full rounded-md border-slate-300 focus:border-lagoon-600 focus:ring-lagoon-600"></textarea></div>
            <a href="mailto:hello@example.com" class="mt-5 inline-flex rounded-md bg-slate-950 px-5 py-3 text-sm font-bold text-white hover:bg-slate-800">Send Email</a>
        </form>
    </div>
</section>
@endsection
