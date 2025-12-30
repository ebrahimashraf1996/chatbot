<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AnswerRequest;
use App\Models\Answer;
use App\Models\FlowStep;
use App\Services\FlowCacheService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AnswerController extends Controller
{
    public function __construct(
        private FlowCacheService $cacheService
    ) {}

    /**
     * Get all answers for a specific flow step
     */
    public function index(FlowStep $step): JsonResponse
    {
        $answers = $step->answers()
            ->with('nextStep:id,step_name')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $answers
        ]);
    }

    /**
     * Create a new answer for a flow step
     */
    public function store(AnswerRequest $request, FlowStep $step): JsonResponse
    {
        $validated = $request->validated();

        // Verify next_step belongs to same flow
        if ($request->next_step_id) {
            $nextStep = FlowStep::find($request->next_step_id);
            if ($nextStep && $nextStep->flow_id !== $step->flow_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Next step must belong to the same flow'
                ], 422);
            }
        }

        $answer = $step->answers()->create($validated);

        // Invalidate cache
        $this->cacheService->invalidateFlow($step->flow_id);

        return response()->json([
            'success' => true,
            'message' => 'Answer created successfully',
            'data' => $answer->load('nextStep:id,question_text')
        ], 201);
    }

    /**
     * Update an existing answer
     */
    public function update(AnswerRequest $request, Answer $answer): JsonResponse
    {
        $validated = $request->validated();

        // Verify next_step belongs to same flow if provided
        if ($request->has('next_step_id') && $request->next_step_id) {
            $nextStep = FlowStep::find($request->next_step_id);
            if ($nextStep && $nextStep->flow_id !== $answer->step->flow_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Next step must belong to the same flow'
                ], 422);
            }
        }

        $answer->update($validated);

        // Invalidate cache
        $this->cacheService->invalidateFlow($answer->step->flow_id);

        return response()->json([
            'success' => true,
            'message' => 'Answer updated successfully',
            'data' => $answer->load('nextStep:id,question_text')
        ]);
    }

    /**
     * Delete an answer
     */
    public function destroy(Answer $answer): JsonResponse
    {
        $flowId = $answer->step->flow_id;

        $answer->delete();

        // Invalidate cache
        $this->cacheService->invalidateFlow($flowId);

        return response()->json([
            'success' => true,
            'message' => 'Answer deleted successfully'
        ]);
    }

    /**
     * Batch create/update answers for a flow step
     */
    public function sync(Request $request, FlowStep $step): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'answers' => 'required|array',
            'answers.*.id' => 'nullable|exists:answers,id',
            'answers.*.answer_value' => 'required|string|max:255',
            'answers.*.answer_label' => 'nullable|string|max:255',
            'answers.*.next_step_id' => 'nullable|exists:flow_steps,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $existingIds = [];
            $synced = [];

            foreach ($request->answers as $answerData) {
                // Verify next_step belongs to same flow
                if (isset($answerData['next_step_id'])) {
                    $nextStep = FlowStep::find($answerData['next_step_id']);
                    if ($nextStep && $nextStep->flow_id !== $step->flow_id) {
                        throw new \Exception('All next steps must belong to the same flow');
                    }
                }

                if (isset($answerData['id'])) {
                    // Update existing
                    $answer = Answer::findOrFail($answerData['id']);
                    $answer->update([
                        'answer_value' => $answerData['answer_value'],
                        'answer_label' => $answerData['answer_label'] ?? null,
                        'next_step_id' => $answerData['next_step_id'] ?? null
                    ]);
                    $existingIds[] = $answer->id;
                    $synced[] = $answer;
                } else {
                    // Create new
                    $answer = $step->answers()->create([
                        'answer_value' => $answerData['answer_value'],
                        'answer_label' => $answerData['answer_label'] ?? null,
                        'next_step_id' => $answerData['next_step_id'] ?? null
                    ]);
                    $existingIds[] = $answer->id;
                    $synced[] = $answer;
                }
            }

            // Delete answers not in the sync list
            $step->answers()->whereNotIn('id', $existingIds)->delete();

            DB::commit();

            // Invalidate cache
            $this->cacheService->invalidateFlow($step->flow_id);

            return response()->json([
                'success' => true,
                'message' => 'Answers synchronized successfully',
                'data' => collect($synced)->load('nextStep:id,step_name')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to sync answers: ' . $e->getMessage()
            ], 422);
        }
    }
}
