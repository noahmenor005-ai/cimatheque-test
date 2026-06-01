<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:standard,vip,imax,premium'],
            'seat_count' => ['required', 'integer', 'min:1', 'max:1000'],
            'is_available' => ['sometimes', 'boolean'],
        ];
    }
}
