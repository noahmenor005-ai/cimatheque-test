<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:120'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'description' => ['required', 'string', 'max:5000'],
            'release_date' => ['nullable', 'date'],
            'age_rating' => ['nullable', 'string', 'max:20'],
            'poster_path' => ['nullable', 'string', 'max:255'],
            'poster_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'trailer_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
