<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Http\Resources\ResidentResource;
use App\Models\Resident;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ResidentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return ResidentResource::collection(Resident::search($request->query('search'))->latest()->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $resident = Resident::create($this->validated($request));
        return ResidentResource::make($resident)->response()->setStatusCode(201);
    }

    public function show(Resident $resident): ResidentResource
    {
        $this->authorize('view', $resident);
        return ResidentResource::make($resident);
    }

    public function update(Request $request, Resident $resident): ResidentResource
    {
        $resident->update($this->validated($request));
        return ResidentResource::make($resident);
    }

    public function destroy(Resident $resident): Response
    {
        $resident->delete();
        return response()->noContent();
    }

    public function payments(Resident $resident): AnonymousResourceCollection
    {
        $this->authorize('view', $resident);
        return PaymentResource::collection($resident->payments()->latest()->paginate(15));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'first_name' => ['required', 'max:255'],
            'last_name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'max:25'],
            'emergency_contact' => ['nullable', 'max:255'],
        ]);
    }
}
