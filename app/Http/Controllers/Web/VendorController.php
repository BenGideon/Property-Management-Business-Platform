<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(): View
    {
        return view('vendors.index', ['vendors' => Vendor::latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('vendors.form', ['vendor' => new Vendor()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Vendor::create($this->validated($request));
        return redirect()->route('vendors.index')->with('success', 'Vendor created.');
    }

    public function show(Vendor $vendor): View
    {
        return view('vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor): View
    {
        return view('vendors.form', compact('vendor'));
    }

    public function update(Request $request, Vendor $vendor): RedirectResponse
    {
        $vendor->update($this->validated($request));
        return redirect()->route('vendors.index')->with('success', 'Vendor updated.');
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        $vendor->delete();
        return redirect()->route('vendors.index')->with('success', 'Vendor deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'max:255'],
            'category' => ['required', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'max:25'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
