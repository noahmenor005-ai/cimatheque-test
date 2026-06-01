<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class ScreeningRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole([User::ROLE_ADMINISTRATEUR, User::ROLE_CAISSIER]) ?? false;
    }

    public function rules(): array
    {
        return [
            'movie_id' => ['required', 'exists:movies,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'starts_at' => ['required', 'date', 'after:now'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:scheduled,open,sold_out,cancelled,finished'],
        ];
    }
}
