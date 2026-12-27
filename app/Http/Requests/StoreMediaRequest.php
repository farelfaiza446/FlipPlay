<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:media,title',
            'type' => 'required|string|in:anime,manga,light_novel',
            'vibe' => 'required|string|max:100',
            'rating' => 'nullable|numeric|between:0,10',
            'synopsis' => 'nullable|string',
            'release_year' => 'nullable|integer|digits:4',
            'cover' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        ];
    }

    /**
     * Custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah terdaftar di sistem.',
            'type.required' => 'Tipe media wajib dipilih.',
            'type.in' => 'Tipe media harus salah satu dari: anime, manga, light_novel.',
            'vibe.required' => 'Vibe atau mood media wajib diisi (contoh: High-Energy, Melancholy, Cozy-Escapism, Binge-Mode).',
            'rating.between' => 'Rating harus berada di antara rentang 0 hingga 10.',
            'release_year.digits' => 'Tahun rilis harus berupa 4 digit angka tahun.',
        ];
    }
}

