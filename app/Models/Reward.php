<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Reward extends Model
{
    protected $fillable = [
        'name',
        'description',
        'points_required',
        'stock',
        'is_active',
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'points_required' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'reward_user')
            ->withPivot(['status', 'redeemed_at', 'fulfilled_at'])
            ->withTimestamps();
    }
}
