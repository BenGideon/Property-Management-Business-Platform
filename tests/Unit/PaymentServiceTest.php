<?php

namespace Tests\Unit;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\PaymentService;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    public function test_calculates_paid_partial_and_overdue_statuses(): void
    {
        $service = new PaymentService();

        $this->assertSame(PaymentStatus::Paid, $service->calculateStatus(new Payment(['amount_due' => 100, 'amount_paid' => 100, 'due_date' => now()])));
        $this->assertSame(PaymentStatus::Partial, $service->calculateStatus(new Payment(['amount_due' => 100, 'amount_paid' => 50, 'due_date' => now()])));
        $this->assertSame(PaymentStatus::Overdue, $service->calculateStatus(new Payment(['amount_due' => 100, 'amount_paid' => 0, 'due_date' => now()->subDay()])));
    }
}
