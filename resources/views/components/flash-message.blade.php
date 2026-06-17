@if (session('success') || session('error'))
    <div data-auto-dismiss class="mb-6 rounded-md border px-4 py-3 text-sm {{ session('success') ? 'border-green-200 bg-green-50 text-green-800' : 'border-red-200 bg-red-50 text-red-800' }}">
        {{ session('success') ?? session('error') }}
    </div>
@endif
