<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\Resident;
use App\Services\Concerns\WritesAuditLogs;
use InvalidArgumentException;

class PaymentService
{
    use WritesAuditLogs;

    public function record(array $data): Payment
    {
        if ((int) $data['amount_paid'] > (int) $data['amount_due']) {
            throw new InvalidArgumentException('Amount paid cannot exceed amount due.');
        }

        $payment = new Payment($data);
        $payment->status = $this->calculateStatus($payment);
        $payment->paid_at = $payment->status === PaymentStatus::Paid ? now() : null;
        $payment->save();

        $this->audit('payment.recorded', $payment, "Payment #{$payment->id} recorded.");

        return $payment;
    }

    public function calculateStatus(Payment $payment): PaymentStatus
    {
        if ($payment->amount_paid >= $payment->amount_due) {
            return PaymentStatus::Paid;
        }

        if ($payment->amount_paid > 0) {
            return PaymentStatus::Partial;
        }

        if ($payment->due_date && $payment->due_date->isPast()) {
            return PaymentStatus::Overdue;
        }

        return PaymentStatus::Pending;
    }

    public function outstandingBalance(Resident $resident): int
    {
        return (int) $resident->payments()
            ->where('status', '!=', PaymentStatus::Paid)
            ->get()
            ->sum(fn (Payment $payment) => max(0, $payment->amount_due - $payment->amount_paid));
    }

    public function markOverdue(): void
    {
        Payment::query()
            ->where('status', PaymentStatus::Pending)
            ->whereDate('due_date', '<', now()->toDateString())
            ->each(function (Payment $payment): void {
                $payment->update(['status' => PaymentStatus::Overdue]);
                $this->audit('payment.overdue', $payment, "Payment #{$payment->id} marked overdue.");
            });
    }
}
