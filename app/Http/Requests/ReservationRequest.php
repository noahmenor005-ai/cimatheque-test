<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'seats' => array_values(array_filter($this->input('seats', []))),
        ]);
    }

    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'screening_id' => ['required', 'exists:screenings,id'],
            'seats' => ['required', 'array', 'min:1', 'max:12'],
            'seats.*' => ['required', 'string', 'max:10'],
        ];
    }
}
