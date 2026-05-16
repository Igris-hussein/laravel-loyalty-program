<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class ExpireInactiveUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:expire-tiers {duration?} {unit?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Downgrade tiers and reset points for inactive users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $duration = (int) ($this->argument('duration') ?? env('HARD_EXPIRY_MONTHS', 6));
        $unit = $this->argument('unit') ?? 'months';

        $threshold = Carbon::now();
        if ($unit === 'minutes') {
            $threshold->subMinutes($duration);
        } elseif ($unit === 'hours') {
            $threshold->subHours($duration);
        } else {
            $threshold->subMonths($duration);
        }

        $this->info("Looking for users inactive since {$threshold->toDateTimeString()}...");

        $users = User::query()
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
            })
            ->get();

        if ($users->isEmpty()) {
            $this->info('No inactive users found.');
            return;
        }

        $count = 0;
        foreach ($users as $user) {
            $user->forceFill([
                'tier_id' => 1,
                'points_balance' => 0,
                'lifetime_points' => 0,
            ])->saveQuietly();
            $count++;
        }

        $this->info("Expired {$count} inactive users successfully.");
    }
}
