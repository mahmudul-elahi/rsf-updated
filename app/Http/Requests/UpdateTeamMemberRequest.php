<?php

namespace App\Http\Requests;

use App\Enums\ProfileLinkType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeamMemberRequest extends FormRequest
{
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
            'name' => ['required', 'string', 'max:255'],
            'role' => ['nullable', 'required_if_accepted:is_published', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'summary' => ['nullable', 'required_if_accepted:is_published', 'string', 'max:1000'],
            'background' => ['nullable', 'string'],
            'expertise' => ['nullable', 'string', 'max:2000'],
            'education' => ['nullable', 'string', 'max:2000'],
            'links' => ['nullable', 'array', 'max:50'],
            'links.*.type' => ['required', Rule::enum(ProfileLinkType::class)],
            'links.*.title' => ['nullable', 'required_with:links.*.url', 'string', 'max:255'],
            'links.*.url' => ['nullable', 'required_with:links.*.title', 'url:http,https', 'max:2000'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'linkedin_url' => ['nullable', 'url:http,https', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
            'has_profile' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
