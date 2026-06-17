<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UnitResource;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class UnitController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return UnitResource::collection(Unit::filtered($request->only(['status', 'property_id', 'building_id']))->latest()->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $unit = Unit::create($this->validated($request));
        return UnitResource::make($unit)->response()->setStatusCode(201);
    }

    public function show(Unit $unit): UnitResource
    {
        return UnitResource::make($unit);
    }

    public function update(Request $request, Unit $unit): UnitResource
    {
        $unit->update($this->validated($request));
        return UnitResource::make($unit);
    }

    public function destroy(Unit $unit): Response
    {
        $unit->delete();
        return response()->noContent();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'building_id' => ['required', 'exists:buildings,id'],
            'unit_number' => ['required', 'max:50'],
            'bedrooms' => ['required', 'integer', 'min:0', 'max:10'],
            'bathrooms' => ['required', 'numeric', 'min:0', 'max:10'],
            'rent_amount' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:vacant,occupied,maintenance,reserved'],
        ]);
    }
}
