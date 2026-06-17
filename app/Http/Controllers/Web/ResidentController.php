<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResidentController extends Controller
{
    public function index(Request $request): View
    {
        return view('residents.index', ['residents' => Resident::search($request->query('search'))->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('residents.form', ['resident' => new Resident(), 'users' => User::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Resident::create($this->validated($request));
        return redirect()->route('residents.index')->with('success', 'Resident created.');
    }

    public function show(Resident $resident): View
    {
        $this->authorize('view', $resident);
        return view('residents.show', compact('resident'));
    }

    public function edit(Resident $resident): View
    {
        return view('residents.form', ['resident' => $resident, 'users' => User::orderBy('name')->get()]);
    }

    public function update(Request $request, Resident $resident): RedirectResponse
    {
        $resident->update($this->validated($request));
        return redirect()->route('residents.index')->with('success', 'Resident updated.');
    }

    public function destroy(Resident $resident): RedirectResponse
    {
        $resident->delete();
        return redirect()->route('residents.index')->with('success', 'Resident deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'first_name' => ['required', 'max:255'],
            'last_name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'max:25'],
            'emergency_contact' => ['nullable', 'max:255'],
        ]);
    }
}
