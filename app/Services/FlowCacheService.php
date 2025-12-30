<?php

namespace App\Services;

use App\Models\Flow;
use App\Models\ServiceNumber;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FlowCacheService
{
    /**
     * Get flow with all related data (steps, answers, actions)
     *
     * @param int $flowId
     * @return Flow|null
     */
    public function getFlowWithSteps(int $flowId): ?Flow
    {
        $cacheKey = "flow:{$flowId}:config";
        $ttl = config('whats_app.cache_flow_ttl', 3600);

        return Cache::remember($cacheKey, $ttl, function () use ($flowId) {
            Log::debug("Cache miss - Loading flow from database", ['flow_id' => $flowId]);

            return Flow::with([
                'steps' => function ($query) {
                    $query->orderBy('order', 'asc')
                        ->with([
                            'answers',
                            'nextStep',
                            'actions' => function ($q) {
                                $q->where('is_active', true)
                                    ->orderBy('order', 'asc');
                            }
                        ]);
                }
            ])->find($flowId);
        });
    }

    /**
     * Get service number with flow
     *
     * @param string $phoneNumber
     * @return ServiceNumber|null
     */
    public function getServiceNumber(string $phoneNumber): ?ServiceNumber
    {
        $cacheKey = "service_number:{$phoneNumber}";
        $ttl = config('whats_app.cache_flow_ttl', 3600);

        return Cache::remember($cacheKey, $ttl, function () use ($phoneNumber) {
            Log::debug("Cache miss - Loading service number from database", ['phone' => $phoneNumber]);

            return ServiceNumber::with('flow')
                ->where('phone_number', $phoneNumber)
                ->first();
        });
    }

    /**
     * Invalidate flow cache
     *
     * @param int $flowId
     * @return void
     */
    public function invalidateFlow(int $flowId): void
    {
        $cacheKey = "flow:{$flowId}:config";
        Cache::forget($cacheKey);

        Log::info("Flow cache invalidated", ['flow_id' => $flowId]);
    }

    /**
     * Invalidate service number cache
     *
     * @param string $phoneNumber
     * @return void
     */
    public function invalidateServiceNumber(string $phoneNumber): void
    {
        $cacheKey = "service_number:{$phoneNumber}";
        Cache::forget($cacheKey);

        Log::info("Service number cache invalidated", ['phone' => $phoneNumber]);
    }

    /**
     * Invalidate all flow-related caches
     *
     * @return void
     */
    public function invalidateAll(): void
    {
        // Clear all flow caches
        Cache::flush();

        Log::info("All caches invalidated");
    }

    /**
     * Warm up cache for a specific flow
     *
     * @param int $flowId
     * @return void
     */
    public function warmUpFlow(int $flowId): void
    {
        $this->invalidateFlow($flowId);
        $this->getFlowWithSteps($flowId);

        Log::info("Flow cache warmed up", ['flow_id' => $flowId]);
    }

    /**
     * Warm up cache for a specific service number
     *
     * @param string $phoneNumber
     * @return void
     */
    public function warmUpServiceNumber(string $phoneNumber): void
    {
        $this->invalidateServiceNumber($phoneNumber);
        $this->getServiceNumber($phoneNumber);

        Log::info("Service number cache warmed up", ['phone' => $phoneNumber]);
    }
}
