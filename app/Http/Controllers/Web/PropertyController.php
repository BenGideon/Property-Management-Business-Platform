<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        return view('properties.index', ['properties' => Property::latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('properties.form', ['property' => new Property()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Property::create($this->validated($request));
        return redirect()->route('properties.index')->with('success', 'Property created.');
    }

    public function show(Property $property): View
    {
        return view('properties.show', compact('property'));
    }

    public function edit(Property $property): View
    {
        return view('properties.form', compact('property'));
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $property->update($this->validated($request));
        return redirect()->route('properties.index')->with('success', 'Property updated.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $property->delete();
        return redirect()->route('properties.index')->with('success', 'Property deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'max:255'],
            'address' => ['required', 'max:255'],
            'city' => ['required', 'max:255'],
            'state' => ['required', 'size:2'],
            'zip' => ['required', 'max:12'],
            'phone' => ['nullable', 'max:25'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
