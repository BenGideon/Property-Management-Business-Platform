<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkOrder;

class WorkOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'property-manager', 'staff', 'maintenance-technician', 'resident']);
    }

    public function view(User $user, WorkOrder $workOrder): bool
    {
        return $user->hasPermissionTo('manage-work-orders')
            || $workOrder->assigned_user_id === $user->id
            || $workOrder->resident?->user_id === $user->id;
    }
}
