<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RedeemRewardRequest;
use App\Http\Requests\StoreRewardRequest;
use App\Http\Requests\UpdateRewardRequest;
use App\Http\Resources\RedemptionResource;
use App\Http\Resources\RewardResource;
use App\Http\Responses\ApiResponse;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Services\RewardRedemptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index(): JsonResponse
    {
        $paginator = Reward::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(15);

        return ApiResponse::success([
            'items' => RewardResource::collection($paginator->items())->resolve(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function show(Reward $reward): JsonResponse
    {
        if (! $reward->is_active) {
            return ApiResponse::error('Resource not found.', 404);
        }

        return ApiResponse::success([
            'reward' => new RewardResource($reward),
        ]);
    }

    public function store(StoreRewardRequest $request): JsonResponse
    {
        $reward = Reward::query()->create($request->validated());

        return ApiResponse::success([
            'reward' => new RewardResource($reward),
        ], 'Reward created successfully', 201);
    }

    public function update(UpdateRewardRequest $request, Reward $reward): JsonResponse
    {
        $reward->update($request->validated());

        return ApiResponse::success([
            'reward' => new RewardResource($reward->fresh()),
        ], 'Reward updated successfully');
    }

    public function destroy(Reward $reward): JsonResponse
    {
        $reward->forceFill(['is_active' => false])->save();

        return ApiResponse::success([
            'reward' => new RewardResource($reward->fresh()),
        ], 'Reward deactivated successfully');
    }

    public function redeem(RedeemRewardRequest $request, Reward $reward, RewardRedemptionService $service): JsonResponse
    {
        $service->redeem($request->user(), $reward);

        return ApiResponse::success([], 'Reward redeemed successfully', 201);
    }

    public function myRewards(Request $request): JsonResponse
    {
        $paginator = RewardRedemption::query()
            ->where('user_id', $request->user()->id)
            ->with('reward')
            ->latest('redeemed_at')
            ->paginate(15);

        return ApiResponse::success([
            'items' => RedemptionResource::collection($paginator->items())->resolve(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }
}
