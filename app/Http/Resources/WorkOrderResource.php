<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'resident_id' => $this->resident_id,
            'unit_id' => $this->unit_id,
            'assigned_user_id' => $this->assigned_user_id,
            'assigned_vendor_id' => $this->assigned_vendor_id,
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority?->value ?? $this->priority,
            'status' => $this->status?->value ?? $this->status,
            'assigned_at' => $this->assigned_at,
            'completed_at' => $this->completed_at,
            'comments_count' => $this->whenCounted('comments'),
        ];
    }
}
