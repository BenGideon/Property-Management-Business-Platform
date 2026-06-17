<?php

namespace Tests\Unit;

use App\Enums\WorkOrderStatus;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use InvalidArgumentException;
use Tests\TestCase;

class WorkOrderServiceTest extends TestCase
{
    public function test_rejects_illegal_status_transition(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $service = new WorkOrderService();
        $workOrder = new WorkOrder(['status' => WorkOrderStatus::Completed]);

        $service->updateStatus($workOrder, WorkOrderStatus::Assigned);
    }
}
