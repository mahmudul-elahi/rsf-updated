<?php

namespace App\Http\Requests;

use App\Enums\PageSchemaType;
use App\Models\Page;
use App\View\ContentLink;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
{
    use HandlesQuestions, HandlesRelatedItems;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'required_unless:schema_type,'.PageSchemaType::FAQ->value, 'string'],
            'related_items' => ['sometimes', 'array', 'max:'.Page::RELATED_ITEMS_COUNT],
            'related_items.*' => ['nullable', Rule::in(ContentLink::keys(['product', 'blog']))],
            'show_contact' => ['sometimes', 'boolean'],
            'redirect_to' => ['nullable', Rule::in(ContentLink::keys(['page', 'blog', 'product']))],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
            'schema_type' => ['sometimes', 'required', Rule::enum(PageSchemaType::class)],
            ...$this->questionRules(max: 100),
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
    public function pageData(): array
    {
        return [
            ...$this->validated(),
            ...$this->relatedItemsData(),
            'faq' => $this->questions(),
        ];
    }
}
