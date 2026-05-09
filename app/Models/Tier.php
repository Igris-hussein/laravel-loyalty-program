<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tier extends Model
{
    protected $fillable = [
        'name',
        'required_points',
        'multiplier',
        'color_hex',
    ];

    protected function casts(): array
    {
        return [
            'required_points' => 'integer',
            'multiplier' => 'decimal:2',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
