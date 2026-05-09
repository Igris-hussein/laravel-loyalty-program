<?php

namespace App\Http\Requests;

class UpdateTierRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:50'],
            'required_points' => ['sometimes', 'required', 'integer', 'min:0'],
            'multiplier' => ['sometimes', 'required', 'numeric', 'min:1.00'],
            'color_hex' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }
}
