<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(): View
    {
        return view('buildings.index', ['buildings' => Building::with('property')->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('buildings.form', ['building' => new Building(), 'properties' => Property::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Building::create($this->validated($request));
        return redirect()->route('buildings.index')->with('success', 'Building created.');
    }

    public function show(Building $building): View
    {
        return view('buildings.show', compact('building'));
    }

    public function edit(Building $building): View
    {
        return view('buildings.form', ['building' => $building, 'properties' => Property::orderBy('name')->get()]);
    }

    public function update(Request $request, Building $building): RedirectResponse
    {
        $building->update($this->validated($request));
        return redirect()->route('buildings.index')->with('success', 'Building updated.');
    }

    public function destroy(Building $building): RedirectResponse
    {
        $building->delete();
        return redirect()->route('buildings.index')->with('success', 'Building deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'name' => ['required', 'max:255'],
            'address' => ['nullable', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
