@props(['message', 'context' => null, 'ctaHref' => null, 'ctaText' => null])
<div class="rounded-lg border border-dashed border-slate-300 bg-white p-8 text-center">
    <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-700">+</div>
    <p class="font-medium text-slate-900">{{ $message }}</p>
    @if ($context)
        <p class="mt-1 text-sm text-slate-500">{{ $context }}</p>
    @endif
    @if ($ctaHref && $ctaText)
        <a href="{{ $ctaHref }}" class="mt-4 inline-flex rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 touch-target">{{ $ctaText }}</a>
    @endif
</div>
