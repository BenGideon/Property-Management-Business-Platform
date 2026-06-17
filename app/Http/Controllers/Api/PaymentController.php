<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PaymentController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return PaymentResource::collection(Payment::latest()->paginate(15));
    }

    public function store(Request $request, PaymentService $service): JsonResponse
    {
        $payment = $service->record($request->validate([
            'resident_id' => ['required', 'exists:residents,id'],
            'lease_id' => ['required', 'exists:leases,id'],
            'amount_due' => ['required', 'integer', 'min:0'],
            'amount_paid' => ['required', 'integer', 'min:0'],
            'due_date' => ['required', 'date'],
            'memo' => ['nullable', 'max:255'],
        ]));

        return PaymentResource::make($payment)->response()->setStatusCode(201);
    }

    public function show(Payment $payment): PaymentResource
    {
        return PaymentResource::make($payment);
    }

    public function destroy(Payment $payment): Response
    {
        $payment->delete();
        return response()->noContent();
    }
}
