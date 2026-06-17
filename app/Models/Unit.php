<?php

namespace App\Models;

use App\Enums\UnitStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = ['property_id', 'building_id', 'unit_number', 'bedrooms', 'bathrooms', 'rent_amount', 'status'];

    protected function casts(): array
    {
        return [
            'status' => UnitStatus::class,
            'rent_amount' => 'integer',
        ];
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }

    public function scopeFiltered(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['property_id'] ?? null, fn (Builder $q, string $id) => $q->where('property_id', $id))
            ->when($filters['building_id'] ?? null, fn (Builder $q, string $id) => $q->where('building_id', $id));
    }
}
