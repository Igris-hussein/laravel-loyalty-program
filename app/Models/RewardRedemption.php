<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RewardRedemption extends Model
{
    protected $table = 'reward_user';

    protected $fillable = [
        'user_id',
        'reward_id',
        'status',
        'redeemed_at',
        'fulfilled_at',
    ];

    protected function casts(): array
    {
        return [
            'redeemed_at' => 'datetime',
            'fulfilled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reward(): BelongsTo
    {
        return $this->belongsTo(Reward::class);
    }
}
