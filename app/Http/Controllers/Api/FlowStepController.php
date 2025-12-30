<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\FlowStepRequest;
use App\Models\Flow;
use App\Models\FlowStep;
use App\Services\FlowCacheService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FlowStepController extends Controller
{
    public function __construct(
        private FlowCacheService $cacheService
    ) {}

    /**
     * Get all steps for a flow
     */
    public function index(Flow $flow): JsonResponse
    {
        $steps = $flow->steps()
            ->with(['answers', 'nextStep', 'actions'])
            ->orderBy('order', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $steps
        ]);
    }

    /**
     * Create new step
     */
    public function store(FlowStepRequest $request, Flow $flow): JsonResponse
    {
        $validated = $request->validated();

        // If this is a start step, unset other start steps
        if ($validated['is_start'] ?? false) {
            $flow->steps()->update(['is_start' => false]);
        }

        // Auto-increment order if not provided
        if (!isset($validated['order'])) {
            $maxOrder = $flow->steps()->max('order') ?? 0;
            $validated['order'] = $maxOrder + 1;
        }

        $step = $flow->steps()->create($validated);

        // Invalidate cache
        $this->cacheService->invalidateFlow($flow->id);

        return response()->json([
            'success' => true,
            'message' => 'Step created successfully',
            'data' => $step->load(['answers', 'actions'])
        ], 201);
    }

    /**
     * Update step
     */
    public function update(FlowStepRequest $request, FlowStep $step): JsonResponse
    {
        $validated = $request->validated();

        // If this is a start step, unset other start steps
        if (($validated['is_start'] ?? false) && !$step->is_start) {
            $step->flow->steps()->where('id', '!=', $step->id)->update(['is_start' => false]);
        }

        $step->update($validated);

        // Invalidate cache
        $this->cacheService->invalidateFlow($step->flow_id);

        return response()->json([
            'success' => true,
            'message' => 'Step updated successfully',
            'data' => $step->load(['answers', 'actions'])
        ]);
    }

    /**
     * Delete step
     */
    public function destroy(FlowStep $step): JsonResponse
    {
        $flowId = $step->flow_id;
        $step->delete();

        // Invalidate cache
        $this->cacheService->invalidateFlow($flowId);

        return response()->json([
            'success' => true,
            'message' => 'Step deleted successfully'
        ]);
    }

    /**
     * Reorder steps
     */
    public function reorder(Request $request, Flow $flow): JsonResponse
    {
        $validated = $request->validate([
            'steps' => 'required|array',
            'steps.*.id' => 'required|exists:flow_steps,id',
            'steps.*.order' => 'required|integer',
        ]);

        foreach ($validated['steps'] as $stepData) {
            FlowStep::where('id', $stepData['id'])
                ->where('flow_id', $flow->id)
                ->update(['order' => $stepData['order']]);
        }

        // Invalidate cache
        $this->cacheService->invalidateFlow($flow->id);

        return response()->json([
            'success' => true,
            'message' => 'Steps reordered successfully'
        ]);
    }
}
