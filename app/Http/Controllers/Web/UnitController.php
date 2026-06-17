<?php

namespace App\Http\Controllers\Web;

use App\Enums\UnitStatus;
use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitController extends Controller
{
    public function index(Request $request): View
    {
        return view('units.index', [
            'units' => Unit::with(['property', 'building'])->filtered($request->only(['status', 'property_id', 'building_id']))->latest()->paginate(15),
            'properties' => Property::orderBy('name')->get(),
            'buildings' => Building::orderBy('name')->get(),
            'statuses' => UnitStatus::cases(),
        ]);
    }

    public function create(): View
    {
        return view('units.form', $this->formData(new Unit()));
    }

    public function store(Request $request): RedirectResponse
    {
        Unit::create($this->validated($request));
        return redirect()->route('units.index')->with('success', 'Unit created.');
    }

    public function show(Unit $unit): View
    {
        return view('units.show', compact('unit'));
    }

    public function edit(Unit $unit): View
    {
        return view('units.form', $this->formData($unit));
    }

    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $unit->update($this->validated($request));
        return redirect()->route('units.index')->with('success', 'Unit updated.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        if ($unit->status === UnitStatus::Occupied) {
            return back()->with('error', 'Occupied units cannot be deleted.');
        }

        $unit->delete();
        return redirect()->route('units.index')->with('success', 'Unit deleted.');
    }

    private function formData(Unit $unit): array
    {
        return [
            'unit' => $unit,
            'properties' => Property::orderBy('name')->get(),
            'buildings' => Building::orderBy('name')->get(),
            'statuses' => UnitStatus::cases(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'building_id' => ['required', 'exists:buildings,id'],
            'unit_number' => ['required', 'max:50'],
            'bedrooms' => ['required', 'integer', 'min:0', 'max:10'],
            'bathrooms' => ['required', 'numeric', 'min:0', 'max:10'],
            'rent_amount' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:vacant,occupied,maintenance,reserved'],
        ]);
    }
}
