<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ActionRequest;
use App\Models\FlowStep;
use App\Models\FlowStepAction;
use App\Services\FlowCacheService;
use App\Enums\Flow\FlowStepActionTypeEnum;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActionController extends Controller
{
    public function __construct(
        private FlowCacheService $cacheService
    ) {}

    /**
     * Get all actions for a specific flow step
     */
    public function index(FlowStep $step): JsonResponse
    {
        $actions = $step->actions()
            ->orderBy('order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $actions
        ]);
    }

    /**
     * Create a new action for a flow step
     */
    public function store(ActionRequest $request, FlowStep $step): JsonResponse
    {
        $validated = $request->validated();

        // Auto-increment order if not provided
        $order = $validated['order'] ?? ($step->actions()->max('order') + 1);

        $action = $step->actions()->create([
            'action_type' => $validated['action_type'],
            'action_config' => $validated['action_config'],
            'order' => $order,
            'max_retries' => $validated['max_retries'] ?? 3,
            'retry_delay' => $validated['retry_delay'] ?? 5,
            'is_active' => $validated['is_active'] ?? true
        ]);

        // Invalidate cache
        $this->cacheService->invalidateFlow($step->flow_id);

        return response()->json([
            'success' => true,
            'message' => 'Action created successfully',
            'data' => $action
        ], 201);
    }

    /**
     * Update an existing action
     */
    public function update(ActionRequest $request, FlowStepAction $action): JsonResponse
    {
        $validated = $request->validated();

        $action->update($validated);

        // Invalidate cache
        $this->cacheService->invalidateFlow($action->step->flow_id);

        return response()->json([
            'success' => true,
            'message' => 'Action updated successfully',
            'data' => $action->fresh()
        ]);
    }

    /**
     * Delete an action
     */
    public function destroy(FlowStepAction $action): JsonResponse
    {
        $flowId = $action->step->flow_id;

        $action->delete();

        // Invalidate cache
        $this->cacheService->invalidateFlow($flowId);

        return response()->json([
            'success' => true,
            'message' => 'Action deleted successfully'
        ]);
    }

    /**
     * Reorder actions for a flow step
     */
    public function reorder(Request $request, FlowStep $step): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'action_ids' => 'required|array',
            'action_ids.*' => 'required|exists:flow_step_actions,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            foreach ($request->action_ids as $index => $actionId) {
                FlowStepAction::where('id', $actionId)
                    ->where('flow_step_id', $step->id)
                    ->update(['order' => $index]);
            }

            DB::commit();

            // Invalidate cache
            $this->cacheService->invalidateFlow($step->flow_id);

            return response()->json([
                'success' => true,
                'message' => 'Actions reordered successfully',
                'data' => $step->actions()->orderBy('order')->get()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to reorder actions'
            ], 422);
        }
    }

}
