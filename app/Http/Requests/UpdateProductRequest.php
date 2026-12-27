<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    use HandlesQuestions;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
            'heading' => ['required', 'string', 'max:255'],
            'product_category_id' => ['nullable', 'integer', Rule::exists('product_categories', 'id')],
            'summary' => ['nullable', 'string', 'max:255'],
            'gallery' => ['nullable', 'array', 'max:6'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['string'],
            ...$this->questionRules(max: 3),
            'description' => ['required', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keyword' => ['nullable', 'string'],
        ];
    }

    /**
     * The validated values ready to save.
     *
     * @return array<string, mixed>
     */
    public function productData(): array
    {
        return [
            ...$this->validated(),
            'faq' => $this->questions(),
        ];
    }
}
