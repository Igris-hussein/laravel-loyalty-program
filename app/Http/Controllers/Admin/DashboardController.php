<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\Tier;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $months = (int) env('HARD_EXPIRY_MONTHS', 6);
        $threshold = Carbon::now()->subMonths($months);

        $inactive_users = User::query()
            ->where(function ($query) use ($threshold) {
                $query->where('last_activity_at', '<', $threshold)
                    ->orWhere(function ($q) use ($threshold) {
                        $q->whereNull('last_activity_at')
                            ->where('created_at', '<', $threshold);
                    });
            })
            ->where(function ($query) {
                $query->where('tier_id', '!=', 1)
                      ->orWhere('points_balance', '>', 0)
                      ->orWhere('lifetime_points', '>', 0);
            })->count();

        $stats = [
            'total_users' => User::query()->count(),
            'total_points' => (int) Transaction::query()->sum('points_earned'),
            'active_rewards' => Reward::query()->where('is_active', true)->count(),
            'pending_redemptions' => RewardRedemption::query()->where('status', 'pending')->count(),
            'inactive_users' => $inactive_users,
            'users_by_tier' => Tier::query()->withCount('users')->orderBy('required_points')->get(),
            'top_reward' => Reward::query()->withCount('users')->orderByDesc('users_count')->first(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function expireInactiveUsers(Request $request): RedirectResponse
    {
        $request->validate([
            'duration' => 'required|integer|min:1',
            'unit' => 'required|in:months,hours,minutes'
        ]);

        Artisan::call('users:expire-tiers', [
            'duration' => $request->duration,
            'unit' => $request->unit
        ]);

        return redirect()->route('admin.dashboard')->with('success', "Inactive users have been expired successfully using a {$request->duration} {$request->unit} threshold.");
    }
}
