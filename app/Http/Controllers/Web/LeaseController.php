<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\Resident;
use App\Models\Unit;
use App\Services\LeaseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaseController extends Controller
{
    public function index(): View
    {
        return view('leases.index', ['leases' => Lease::with(['resident', 'unit'])->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('leases.form', ['lease' => new Lease(), 'residents' => Resident::orderBy('last_name')->get(), 'units' => Unit::orderBy('unit_number')->get()]);
    }

    public function store(Request $request, LeaseService $service): RedirectResponse
    {
        $service->create($request->validate([
            'resident_id' => ['required', 'exists:residents,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'lease_start' => ['required', 'date'],
            'lease_end' => ['required', 'date', 'after:lease_start'],
            'monthly_rent' => ['required', 'integer', 'min:0'],
            'deposit_amount' => ['required', 'integer', 'min:0'],
        ]));

        return redirect()->route('leases.index')->with('success', 'Lease created.');
    }

    public function show(Lease $lease): View
    {
        return view('leases.show', compact('lease'));
    }

    public function destroy(Lease $lease): RedirectResponse
    {
        $lease->delete();
        return redirect()->route('leases.index')->with('success', 'Lease deleted.');
    }

    public function terminate(Lease $lease, LeaseService $service): RedirectResponse
    {
        $service->terminate($lease);
        return redirect()->route('leases.index')->with('success', 'Lease terminated.');
    }
}
