<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\Tier;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::query()->count(),
            'total_points' => (int) Transaction::query()->sum('points_earned'),
            'active_rewards' => Reward::query()->where('is_active', true)->count(),
            'pending_redemptions' => RewardRedemption::query()->where('status', 'pending')->count(),
            'users_by_tier' => Tier::query()->withCount('users')->orderBy('required_points')->get(),
            'top_reward' => Reward::query()->withCount('users')->orderByDesc('users_count')->first(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
