<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'points_balance',
        'lifetime_points',
        'tier_id',
        'is_admin',
        'last_activity_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'points_balance' => 'integer',
            'lifetime_points' => 'integer',
            'last_activity_at' => 'datetime',
        ];
    }

    public function tier(): BelongsTo
    {
        return $this->belongsTo(Tier::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function rewards(): BelongsToMany
    {
        return $this->belongsToMany(Reward::class, 'reward_user')
            ->withPivot(['status', 'redeemed_at', 'fulfilled_at'])
            ->withTimestamps();
    }

    public function rewardRedemptions(): HasMany
    {
        return $this->hasMany(RewardRedemption::class);
    }

    public function upgradeTier(): void
    {
        $tier = Tier::query()
            ->orderByDesc('required_points')
            ->get()
            ->first(function (Tier $t): bool {
                return $this->lifetime_points >= $t->required_points;
            });

        if ($tier) {
            $this->forceFill(['tier_id' => $tier->id])->saveQuietly();
        }
    }
}
