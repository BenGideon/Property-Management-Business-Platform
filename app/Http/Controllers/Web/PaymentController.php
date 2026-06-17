<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Resident;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('payments.index', ['payments' => Payment::with(['resident', 'lease'])->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('payments.form', ['payment' => new Payment(), 'residents' => Resident::orderBy('last_name')->get(), 'leases' => Lease::latest()->get()]);
    }

    public function store(Request $request, PaymentService $service): RedirectResponse
    {
        $service->record($request->validate([
            'resident_id' => ['required', 'exists:residents,id'],
            'lease_id' => ['required', 'exists:leases,id'],
            'amount_due' => ['required', 'integer', 'min:0'],
            'amount_paid' => ['required', 'integer', 'min:0'],
            'due_date' => ['required', 'date'],
            'memo' => ['nullable', 'max:255'],
        ]));

        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }

    public function show(Payment $payment): View
    {
        return view('payments.show', compact('payment'));
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }
}
