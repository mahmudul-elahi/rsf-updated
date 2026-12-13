<?php

namespace App\Http\Requests;

use App\Enums\ProductCategory;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    use HandlesQuestions;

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'heading' => 'required|string|max:255',
            'category' => ['nullable', Rule::enum(ProductCategory::class)],
            'summary' => 'nullable|string|max:255',
            'gallery' => 'nullable|array|max:6',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'remove_gallery' => 'nullable|array',
            'remove_gallery.*' => 'string',
            ...$this->questionRules(max: 3),
            'description' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keyword' => 'nullable|string',
        ];
    }
}
