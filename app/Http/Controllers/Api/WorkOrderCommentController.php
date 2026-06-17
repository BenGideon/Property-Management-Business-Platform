<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkOrderCommentController extends Controller
{
    public function __invoke(Request $request, WorkOrder $workOrder, WorkOrderService $service): JsonResponse
    {
        $data = $request->validate(['comment' => ['required', 'string', 'max:1000']]);
        $comment = $service->addComment($workOrder, $request->user(), $data['comment']);

        return response()->json(['data' => $comment->load('user')], 201);
    }
}
