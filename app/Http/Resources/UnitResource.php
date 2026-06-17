<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UnitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'property_id' => $this->property_id,
            'building_id' => $this->building_id,
            'unit_number' => $this->unit_number,
            'bedrooms' => $this->bedrooms,
            'bathrooms' => $this->bathrooms,
            'rent_amount' => $this->rent_amount,
            'status' => $this->status?->value ?? $this->status,
        ];
    }
}
