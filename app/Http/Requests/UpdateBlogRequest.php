<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogRequest extends FormRequest
{
    use HandlesPublishDate, HandlesQuestions;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:10240',
            'author_id' => ['nullable', Rule::exists('team_members', 'id')->where('has_profile', true)],
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
            'client_website' => 'nullable|url|max:255',
            ...$this->questionRules(max: 3),
            ...$this->publishRules(),
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keyword' => 'nullable|string',
        ];
    }
}
