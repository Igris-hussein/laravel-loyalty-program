<?php

namespace Database\Seeders;

use App\Models\Tier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $bronze = Tier::query()->orderBy('required_points')->firstOrFail();

        User::query()->updateOrCreate(
            ['email' => 'admin@babibeauty.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'tier_id' => $bronze->id,
                'is_admin' => true,
                'points_balance' => 0,
                'lifetime_points' => 0,
            ]
        );
    }
}
