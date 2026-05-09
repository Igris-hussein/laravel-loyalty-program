<?php

namespace App\Http\Requests;

class StoreTierRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'required_points' => ['required', 'integer', 'min:0'],
            'multiplier' => ['required', 'numeric', 'min:1.00'],
            'color_hex' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }
}
