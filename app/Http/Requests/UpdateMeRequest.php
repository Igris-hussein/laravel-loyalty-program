<?php

namespace App\Http\Requests;

use Illuminate\Validation\Validator;

class UpdateMeRequest extends ApiFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'password' => ['sometimes', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->filled('name') && ! $this->filled('password')) {
                $validator->errors()->add('name', 'Provide at least one of name or password to update.');
            }
        });
    }
}
