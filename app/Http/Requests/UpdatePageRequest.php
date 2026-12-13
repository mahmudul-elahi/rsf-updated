<?php

namespace App\Http\Requests;

use App\Enums\PageSchemaType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    use HandlesQuestions;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => ['nullable', 'required_unless:schema_type,'.PageSchemaType::FAQ->value, 'string'],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'schema_type' => ['sometimes', 'required', Rule::enum(PageSchemaType::class)],
            ...$this->questionRules(max: 100),
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keyword' => 'nullable|string',
        ];
    }
}
