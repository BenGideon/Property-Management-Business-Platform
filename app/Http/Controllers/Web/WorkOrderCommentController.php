<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WorkOrderCommentController extends Controller
{
    public function __invoke(Request $request, WorkOrder $workOrder, WorkOrderService $service): RedirectResponse
    {
        $data = $request->validate(['comment' => ['required', 'string', 'max:1000']]);
        $service->addComment($workOrder, $request->user(), $data['comment']);

        return back()->with('success', 'Comment added.');
    }
}
