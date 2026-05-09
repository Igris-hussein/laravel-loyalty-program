<?php

namespace App\Observers;

use App\Models\Tier;
use App\Models\User;

class TierObserver
{
    public function saved(Tier $tier): void
    {
        User::query()->chunkById(200, function ($users): void {
            foreach ($users as $user) {
                $user->upgradeTier();
            }
        });
    }
}
