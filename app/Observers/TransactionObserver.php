<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\User;

class TransactionObserver
{
    public function creating(Transaction $transaction): void
    {
        $user = User::query()->with('tier')->findOrFail($transaction->user_id);
        $multiplier = (float) $user->tier->multiplier;
        $transaction->points_earned = (int) floor((float) $transaction->amount * $multiplier);
    }

    public function created(Transaction $transaction): void
    {
        $user = $transaction->user()->firstOrFail();
        $user->increment('points_balance', $transaction->points_earned);
        $user->increment('lifetime_points', $transaction->points_earned);
        $user->refresh();
        $user->upgradeTier();
        $user->forceFill(['last_activity_at' => now()])->saveQuietly();
    }
}
