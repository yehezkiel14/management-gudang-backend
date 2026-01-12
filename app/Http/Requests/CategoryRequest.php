<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // untuk sementara izinkan semua request
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // tambahkan aturan validasi untuk category
        return [
            'name' => 'required|string|max:255|unique:categories,name,' . $this->route('category'),
            'tagline' => 'nullable|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
        ];
    }
}
