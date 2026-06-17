<?php

namespace App\Http\Controllers\Api;

use App\Enums\WorkOrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\WorkOrderResource;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class WorkOrderController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return WorkOrderResource::collection(WorkOrder::withCount('comments')->filtered($request->only(['status', 'priority', 'unit_id']))->latest()->paginate(15));
    }

    public function store(Request $request, WorkOrderService $service): JsonResponse
    {
        $workOrder = $service->create($this->validated($request));
        return WorkOrderResource::make($workOrder)->response()->setStatusCode(201);
    }

    public function show(WorkOrder $workOrder): WorkOrderResource
    {
        $this->authorize('view', $workOrder);
        return WorkOrderResource::make($workOrder->loadCount('comments'));
    }

    public function update(Request $request, WorkOrder $workOrder): WorkOrderResource
    {
        $workOrder->update($this->validated($request));
        return WorkOrderResource::make($workOrder);
    }

    public function updateStatus(Request $request, WorkOrder $workOrder, WorkOrderService $service): WorkOrderResource
    {
        $data = $request->validate(['status' => ['required', 'in:assigned,in_progress,completed,cancelled']]);
        return WorkOrderResource::make($service->updateStatus($workOrder, WorkOrderStatus::from($data['status'])));
    }

    public function destroy(WorkOrder $workOrder): Response
    {
        $workOrder->delete();
        return response()->noContent();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'resident_id' => ['required', 'exists:residents,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'assigned_user_id' => ['nullable', 'exists:users,id'],
            'assigned_vendor_id' => ['nullable', 'exists:vendors,id'],
            'title' => ['required', 'max:255'],
            'description' => ['required'],
            'priority' => ['required', 'in:low,medium,high,emergency'],
            'status' => ['sometimes', 'in:submitted,assigned,in_progress,completed,cancelled'],
        ]);
    }
}
