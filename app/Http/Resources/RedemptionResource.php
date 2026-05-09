<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RedemptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reward_id' => $this->reward_id,
            'status' => $this->status,
            'redeemed_at' => $this->redeemed_at,
            'fulfilled_at' => $this->fulfilled_at,
            'reward' => new RewardResource($this->whenLoaded('reward')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
