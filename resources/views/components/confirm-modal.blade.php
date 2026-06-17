<div data-confirm-modal class="fixed inset-0 z-50 hidden bg-slate-900/50 p-4">
    <div class="mx-auto mt-24 max-w-md rounded-lg bg-white p-6 shadow-xl">
        <h2 class="text-lg font-semibold text-slate-900">Delete <span data-confirm-name></span>?</h2>
        <p class="mt-2 text-sm text-slate-600">This action cannot be undone.</p>
        <form method="POST" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <button type="button" data-confirm-cancel class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 touch-target">Cancel</button>
            <button class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 touch-target">Delete</button>
        </form>
    </div>
</div>
