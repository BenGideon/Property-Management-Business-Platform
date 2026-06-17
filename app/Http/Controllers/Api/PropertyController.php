<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class PropertyController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return PropertyResource::collection(Property::latest()->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $property = Property::create($this->validated($request));
        return PropertyResource::make($property)->response()->setStatusCode(201);
    }

    public function show(Property $property): PropertyResource
    {
        return PropertyResource::make($property);
    }

    public function update(Request $request, Property $property): PropertyResource
    {
        $property->update($this->validated($request));
        return PropertyResource::make($property);
    }

    public function destroy(Property $property): Response
    {
        $property->delete();
        return response()->noContent();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'max:255'],
            'address' => ['required', 'max:255'],
            'city' => ['required', 'max:255'],
            'state' => ['required', 'size:2'],
            'zip' => ['required', 'max:12'],
            'phone' => ['nullable', 'max:25'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}
