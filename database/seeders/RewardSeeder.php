<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Free Lipstick', 'points_required' => 200, 'stock' => 50],
            ['name' => '10% Off Voucher', 'points_required' => 150, 'stock' => 100],
            ['name' => 'Free Mascara', 'points_required' => 350, 'stock' => 30],
            ['name' => 'Birthday Gift Set', 'points_required' => 800, 'stock' => 20],
        ];

        foreach ($rows as $row) {
            Reward::query()->updateOrCreate(
                ['name' => $row['name']],
                [
                    'description' => null,
                    'points_required' => $row['points_required'],
                    'stock' => $row['stock'],
                    'is_active' => true,
                ]
            );
        }
    }
}
