<?php

namespace Tests\Feature;

use App\Models\Reward;
use App\Models\Tier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LoyaltyApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_register_returns_token_and_user_envelope(): void
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Customer One',
            'email' => 'customer@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token', 'user' => ['email']]])
            ->assertJsonPath('data.user.email', 'customer@example.com');
    }

    public function test_login_returns_422_for_invalid_credentials(): void
    {
        $response = $this->postJson('/api/v1/login', [
            'email' => 'admin@babibeauty.test',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_transaction_awards_points_and_updates_tier(): void
    {
        $user = User::factory()->create([
            'email' => 'u1@example.com',
            'tier_id' => Tier::query()->where('name', 'Bronze')->value('id'),
            'points_balance' => 0,
            'lifetime_points' => 0,
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/transactions', [
            'amount' => 100,
            'description' => 'Test purchase',
        ])->assertCreated();

        $user->refresh();
        $this->assertGreaterThan(0, $user->points_balance);
        $this->assertSame($user->points_balance, $user->lifetime_points);
    }

    public function test_redeem_reward_fails_when_insufficient_points(): void
    {
        $user = User::factory()->create([
            'tier_id' => Tier::query()->where('name', 'Bronze')->value('id'),
            'points_balance' => 0,
            'lifetime_points' => 0,
        ]);

        $reward = Reward::query()->firstOrFail();

        Sanctum::actingAs($user);

        $this->postJson("/api/v1/rewards/{$reward->id}/redeem")
            ->assertStatus(422)
            ->assertJsonPath('errors.points.0', 'Insufficient points');
    }

    public function test_admin_api_forbidden_for_non_admin(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
            'tier_id' => Tier::query()->where('name', 'Bronze')->value('id'),
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/rewards', [
            'name' => 'X',
            'points_required' => 10,
            'stock' => 1,
        ])->assertForbidden()
            ->assertJsonPath('message', 'You do not have permission to perform this action.');
    }
}
