<?php

namespace App\Services;

use App\Models\Reward;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;

class RewardRedemptionService
{
    public function redeem(User $user, Reward $reward): void
    {
        if (config('loyalty.single_redemption_per_reward')) {
            $already = $user->rewards()->where('rewards.id', $reward->id)->exists();
            if ($already) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => ['reward' => ['You have already redeemed this reward.']],
                ], 422));
            }
        }

        DB::transaction(function () use ($user, $reward): void {
            $lockedReward = Reward::query()->whereKey($reward->id)->lockForUpdate()->firstOrFail();
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            if (! $lockedReward->is_active) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => ['reward' => ['This reward is not available.']],
                ], 422));
            }

            if ($lockedReward->stock <= 0) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => ['reward' => ['This reward is out of stock']],
                ], 422));
            }

            if ($lockedUser->points_balance < $lockedReward->points_required) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => ['points' => ['Insufficient points']],
                ], 422));
            }

            $lockedReward->decrement('stock');
            $lockedUser->decrement('points_balance', $lockedReward->points_required);

            $lockedUser->rewards()->attach($lockedReward->id, [
                'status' => 'pending',
                'redeemed_at' => now(),
            ]);
        });
    }
}
