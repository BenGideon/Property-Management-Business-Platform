<?php

namespace App\Http\Controllers\Web;

use App\Enums\WorkOrderPriority;
use App\Enums\WorkOrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Models\Unit;
use App\Models\Vendor;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkOrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('work-orders.index', [
            'workOrders' => WorkOrder::with(['resident', 'unit', 'assignedUser', 'assignedVendor'])->filtered($request->only(['status', 'priority', 'unit_id']))->latest()->paginate(15),
            'statuses' => WorkOrderStatus::cases(),
            'priorities' => WorkOrderPriority::cases(),
            'units' => Unit::orderBy('unit_number')->get(),
        ]);
    }

    public function board(): View
    {
        return view('work-orders.board', [
            'columns' => WorkOrder::withCount('comments')->with(['unit', 'assignedUser', 'assignedVendor'])
                ->whereIn('status', ['submitted', 'assigned', 'in_progress', 'completed'])
                ->get()
                ->groupBy(fn (WorkOrder $workOrder) => $workOrder->status->value),
        ]);
    }

    public function create(): View
    {
        return view('work-orders.form', $this->formData(new WorkOrder()));
    }

    public function store(Request $request, WorkOrderService $service): RedirectResponse
    {
        $service->create($this->validated($request));
        return redirect()->route('work-orders.index')->with('success', 'Work order created.');
    }

    public function show(WorkOrder $workOrder): View
    {
        $this->authorize('view', $workOrder);
        return view('work-orders.show', ['workOrder' => $workOrder->load(['comments.user', 'resident', 'unit'])]);
    }

    public function edit(WorkOrder $workOrder): View
    {
        return view('work-orders.form', $this->formData($workOrder));
    }

    public function update(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        $workOrder->update($this->validated($request));
        return redirect()->route('work-orders.index')->with('success', 'Work order updated.');
    }

    public function destroy(WorkOrder $workOrder): RedirectResponse
    {
        $workOrder->delete();
        return redirect()->route('work-orders.index')->with('success', 'Work order deleted.');
    }

    private function formData(WorkOrder $workOrder): array
    {
        return [
            'workOrder' => $workOrder,
            'residents' => Resident::orderBy('last_name')->get(),
            'units' => Unit::orderBy('unit_number')->get(),
            'vendors' => Vendor::orderBy('name')->get(),
            'statuses' => WorkOrderStatus::cases(),
            'priorities' => WorkOrderPriority::cases(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'resident_id' => ['required', 'exists:residents,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'assigned_user_id' => ['nullable', 'exists:users,id', 'required_without:assigned_vendor_id'],
            'assigned_vendor_id' => ['nullable', 'exists:vendors,id', 'required_without:assigned_user_id'],
            'title' => ['required', 'max:255'],
            'description' => ['required'],
            'priority' => ['required', 'in:low,medium,high,emergency'],
            'status' => ['sometimes', 'in:submitted,assigned,in_progress,completed,cancelled'],
        ]);
    }
}
