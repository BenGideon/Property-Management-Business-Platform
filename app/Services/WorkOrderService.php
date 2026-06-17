<?php

namespace App\Services;

use App\Enums\WorkOrderStatus;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WorkOrder;
use App\Models\WorkOrderComment;
use App\Services\Concerns\WritesAuditLogs;
use InvalidArgumentException;

class WorkOrderService
{
    use WritesAuditLogs;

    private const TRANSITIONS = [
        'submitted' => ['assigned', 'cancelled'],
        'assigned' => ['in_progress', 'cancelled'],
        'in_progress' => ['completed', 'assigned', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function create(array $data): WorkOrder
    {
        $workOrder = WorkOrder::create($data + ['status' => WorkOrderStatus::Submitted]);
        $this->audit('work_order.created', $workOrder, "Work order #{$workOrder->id} submitted.");

        return $workOrder;
    }

    public function assign(WorkOrder $workOrder, int $assigneeId, string $assigneeType): WorkOrder
    {
        if (in_array($workOrder->status, [WorkOrderStatus::Completed, WorkOrderStatus::Cancelled], true)) {
            throw new InvalidArgumentException('Terminal work orders cannot be assigned.');
        }

        if (! in_array($assigneeType, ['user', 'vendor'], true)) {
            throw new InvalidArgumentException('Assignee type must be user or vendor.');
        }

        $assigneeType === 'user' ? User::findOrFail($assigneeId) : Vendor::findOrFail($assigneeId);

        $workOrder->update([
            'assigned_user_id' => $assigneeType === 'user' ? $assigneeId : null,
            'assigned_vendor_id' => $assigneeType === 'vendor' ? $assigneeId : null,
            'assigned_at' => now(),
            'status' => WorkOrderStatus::Assigned,
        ]);

        $this->audit('work_order.assigned', $workOrder, "Work order #{$workOrder->id} assigned to {$assigneeType} #{$assigneeId}.");

        return $workOrder->refresh();
    }

    public function updateStatus(WorkOrder $workOrder, WorkOrderStatus $status): WorkOrder
    {
        $current = $workOrder->status->value;

        if (! in_array($status->value, self::TRANSITIONS[$current] ?? [], true)) {
            throw new InvalidArgumentException("Cannot move work order from {$current} to {$status->value}.");
        }

        $workOrder->update([
            'status' => $status,
            'completed_at' => $status === WorkOrderStatus::Completed ? now() : $workOrder->completed_at,
        ]);

        $this->audit('work_order.status_updated', $workOrder, "Work order #{$workOrder->id} moved to {$status->value}.");

        return $workOrder->refresh();
    }

    public function complete(WorkOrder $workOrder): WorkOrder
    {
        return $this->updateStatus($workOrder, WorkOrderStatus::Completed);
    }

    public function addComment(WorkOrder $workOrder, User $user, string $comment): WorkOrderComment
    {
        return $workOrder->comments()->create([
            'user_id' => $user->id,
            'comment' => $comment,
        ]);
    }
}
