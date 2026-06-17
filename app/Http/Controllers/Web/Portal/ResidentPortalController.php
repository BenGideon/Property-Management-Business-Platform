<?php

namespace App\Http\Controllers\Web\Portal;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Services\PaymentService;
use App\Services\WorkOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResidentPortalController extends Controller
{
    public function dashboard(Request $request, PaymentService $payments): View
    {
        $resident = $this->resident($request);

        return view('portal.dashboard', [
            'resident' => $resident,
            'lease' => $resident?->leases()->with('unit.property')->latest()->first(),
            'balance' => $resident ? $payments->outstandingBalance($resident) : 0,
            'nextPayment' => $resident?->payments()->orderBy('due_date')->first(),
        ]);
    }

    public function lease(Request $request): View
    {
        $resident = $this->resident($request);
        return view('portal.lease', ['lease' => $resident?->leases()->with('unit.property')->latest()->first()]);
    }

    public function payments(Request $request): View
    {
        $resident = $this->resident($request);
        return view('portal.payments', ['payments' => $resident?->payments()->latest()->paginate(15)]);
    }

    public function serviceRequests(Request $request): View
    {
        $resident = $this->resident($request);
        return view('portal.service-requests', ['workOrders' => $resident?->workOrders()->latest()->paginate(15)]);
    }

    public function storeServiceRequest(Request $request, WorkOrderService $service): RedirectResponse
    {
        $resident = $this->resident($request);
        abort_unless($resident, 403);

        $lease = $resident->leases()->latest()->firstOrFail();
        $data = $request->validate([
            'title' => ['required', 'max:255'],
            'description' => ['required'],
            'priority' => ['required', 'in:low,medium,high,emergency'],
        ]);

        $service->create($data + ['resident_id' => $resident->id, 'unit_id' => $lease->unit_id]);

        return back()->with('success', 'Service request submitted.');
    }

    private function resident(Request $request): ?Resident
    {
        return $request->user()->resident;
    }
}
