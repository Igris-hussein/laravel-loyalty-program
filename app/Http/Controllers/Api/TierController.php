<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTierRequest;
use App\Http\Requests\UpdateTierRequest;
use App\Http\Resources\TierResource;
use App\Http\Responses\ApiResponse;
use App\Models\Tier;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class TierController extends Controller
{
    public function index(): JsonResponse
    {
        $tiers = Tier::query()->orderBy('required_points')->get();

        return ApiResponse::success([
            'items' => TierResource::collection($tiers)->resolve(),
        ]);
    }

    public function show(Tier $tier): JsonResponse
    {
        return ApiResponse::success([
            'tier' => new TierResource($tier),
        ]);
    }

    public function store(StoreTierRequest $request): JsonResponse
    {
        $tier = Tier::query()->create($request->validated());

        return ApiResponse::success([
            'tier' => new TierResource($tier),
        ], 'Tier created successfully', 201);
    }

    public function update(UpdateTierRequest $request, Tier $tier): JsonResponse
    {
        $tier->update($request->validated());

        return ApiResponse::success([
            'tier' => new TierResource($tier->fresh()),
        ], 'Tier updated successfully');
    }

    public function destroy(Tier $tier): JsonResponse
    {
        if (User::query()->where('tier_id', $tier->id)->exists()) {
            return ApiResponse::error('Validation failed', 422, [
                'tier' => ['Cannot delete a tier that is assigned to users.'],
            ]);
        }

        $tier->delete();

        return ApiResponse::success([], 'Tier deleted successfully');
    }
}
