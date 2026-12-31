<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => ['required', 'image', 'mimes:jpg,png,jpeg,gif,webp', 'max:10240'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required'],
            'is_featured' => ['sometimes', 'boolean'],
            'home_position' => ['nullable', 'integer', 'between:1,'.Project::HOME_COUNT],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_keyword' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
            'client_website' => ['nullable', 'url'],
        ];
    }
}
