<?php

namespace App\Http\Requests;

use App\View\HomepageContent;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHomepageRequest extends FormRequest
{
    private const string NO_REPLY_FIELD = 'Keep the phone or the email in the contact form, so you can reply.';

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hero_title' => ['nullable', 'string', 'max:150'],
            'hero_subtitle' => ['nullable', 'string', 'max:400'],
            'hero_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'consultation_label' => ['nullable', 'string', 'max:60'],
            'solutions_label' => ['nullable', 'string', 'max:60'],
            'clients_title' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'advantages_title' => ['nullable', 'string', 'max:100'],
            'faq_title' => ['nullable', 'string', 'max:100'],
            'contact_title' => ['nullable', 'string', 'max:100'],
            'contact_intro' => ['nullable', 'string', 'max:500'],
            'contact_submit' => ['nullable', 'string', 'max:60'],
            'statistics' => ['nullable', 'array', 'max:'.HomepageContent::STATISTICS_COUNT],
            'statistics.*.value' => ['nullable', 'required_with:statistics.*.label', 'string', 'max:20'],
            'statistics.*.label' => ['nullable', 'required_with:statistics.*.value', 'string', 'max:40'],
            'advantages' => ['nullable', 'array', 'max:'.HomepageContent::ADVANTAGES_MAX],
            'advantages.*.title' => ['nullable', 'required_with:advantages.*.text', 'string', 'max:100'],
            'advantages.*.text' => ['nullable', 'string', 'max:400'],
            'faq' => ['nullable', 'array', 'max:'.HomepageContent::FAQ_MAX],
            'faq.*.question' => ['nullable', 'required_with:faq.*.answer', 'string', 'max:255'],
            'faq.*.answer' => ['nullable', 'required_with:faq.*.question', 'string', 'max:2000'],
            'contact_fields' => ['required', 'array', function (string $attribute, mixed $value, Closure $fail): void {
                if (is_array($value) && array_intersect(HomepageContent::REPLY_CONTACT_FIELDS, $value) === []) {
                    $fail(self::NO_REPLY_FIELD);
                }
            }],
            'contact_fields.*' => [Rule::in(HomepageContent::OPTIONAL_CONTACT_FIELDS)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'contact_fields.required' => self::NO_REPLY_FIELD,
        ];
    }
}
