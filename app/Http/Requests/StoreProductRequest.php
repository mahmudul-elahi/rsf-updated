<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'heading' => 'required|string|max:255',
            'product_category_id' => ['nullable', 'integer', Rule::exists('product_categories', 'id')],
            'summary' => 'nullable|string|max:255',
            'gallery' => 'nullable|array|max:6',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            ...$this->questionRules(max: 3),
            'description' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keyword' => 'nullable|string',
        ];
    }
}
