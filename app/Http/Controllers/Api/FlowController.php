<?php

namespace App\Http\Controllers\Api;

use App\Enums\Flow\FlowStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\FlowRequest;
use App\Models\Flow;
use App\Services\FlowCacheService;
use Illuminate\Http\JsonResponse;

class FlowController extends Controller
{
    public function __construct(
        private FlowCacheService $cacheService
    ) {}

    /**
     * Get all flows
     */
    public function index(): JsonResponse
    {
        $flows = Flow::with('steps')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $flows
        ]);
    }

    /**
     * Get single flow with all relationships
     */
    public function show(Flow $flow): JsonResponse
    {
        $flow->load([
            'steps' => function ($query) {
                $query->orderBy('order', 'asc')
                    ->with(['answers', 'nextStep', 'actions' => function ($q) {
                        $q->orderBy('order', 'asc');
                    }]);
            }
        ]);

        return response()->json([
            'success' => true,
            'data' => $flow
        ]);
    }

    /**
     * Create new flow
     */
    public function store(FlowRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $flow = Flow::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? FlowStatusEnum::Active,
            'is_active' => $validated['is_active'] ?? true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Flow created successfully',
            'data' => $flow
        ], 201);
    }

    /**
     * Update flow
     */
    public function update(FlowRequest $request, Flow $flow): JsonResponse
    {
        $flow->update($request->validated());

        // Invalidate cache
        $this->cacheService->invalidateFlow($flow->id);

        return response()->json([
            'success' => true,
            'message' => 'Flow updated successfully',
            'data' => $flow
        ]);
    }

    /**
     * Delete flow
     */
    public function destroy(Flow $flow): JsonResponse
    {
        $flow->delete();

        // Invalidate cache
        $this->cacheService->invalidateFlow($flow->id);

        return response()->json([
            'success' => true,
            'message' => 'Flow deleted successfully'
        ]);
    }

    /**
     * Duplicate flow
     */
    public function duplicate(Flow $flow): JsonResponse
    {
        $newFlow = $flow->replicate();
        $newFlow->name = $flow->name . ' (Copy)';
        $newFlow->save();

        // Copy steps
        foreach ($flow->steps as $step) {
            $newStep = $step->replicate();
            $newStep->flow_id = $newFlow->id;
            $newStep->save();

            // Copy answers
            foreach ($step->answers as $answer) {
                $newAnswer = $answer->replicate();
                $newAnswer->flow_step_id = $newStep->id;
                $newAnswer->save();
            }

            // Copy actions
            foreach ($step->actions as $action) {
                $newAction = $action->replicate();
                $newAction->flow_step_id = $newStep->id;
                $newAction->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Flow duplicated successfully',
            'data' => $newFlow->load('steps')
        ], 201);
    }
}
