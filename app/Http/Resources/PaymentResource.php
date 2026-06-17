<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'resident_id' => $this->resident_id,
            'lease_id' => $this->lease_id,
            'amount_due' => $this->amount_due,
            'amount_paid' => $this->amount_paid,
            'due_date' => $this->due_date,
            'paid_at' => $this->paid_at,
            'status' => $this->status?->value ?? $this->status,
            'memo' => $this->memo,
        ];
    }
}
