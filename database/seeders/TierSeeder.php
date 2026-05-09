<?php

namespace Database\Seeders;

use App\Models\Tier;
use Illuminate\Database\Seeder;

class TierSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Bronze', 'required_points' => 0, 'multiplier' => '1.00', 'color_hex' => '#CD7F32'],
            ['name' => 'Silver', 'required_points' => 500, 'multiplier' => '1.25', 'color_hex' => '#C0C0C0'],
            ['name' => 'Gold', 'required_points' => 2000, 'multiplier' => '1.50', 'color_hex' => '#FFD700'],
            ['name' => 'Platinum', 'required_points' => 5000, 'multiplier' => '2.00', 'color_hex' => '#E5E4E2'],
        ];

        foreach ($rows as $row) {
            Tier::query()->updateOrCreate(
                ['name' => $row['name']],
                $row
            );
        }
    }
}
