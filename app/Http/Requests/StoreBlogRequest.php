<?php

namespace App\Http\Requests;

use App\Models\Blog;
use App\View\ContentLink;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBlogRequest extends FormRequest
{
    use HandlesPublishDate, HandlesQuestions, HandlesRelatedItems;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
            'author_id' => ['nullable', Rule::exists('team_members', 'id')->where('has_profile', true)],
            'heading' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'client_website' => ['nullable', 'url', 'max:255'],
            'related_items' => ['sometimes', 'array', 'max:'.Blog::RELATED_ITEMS_COUNT],
            'related_items.*' => ['nullable', Rule::in(ContentLink::keys(['product', 'blog', 'page']))],
            ...$this->questionRules(max: 3),
            ...$this->publishRules(),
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
    public function blogData(): array
    {
        return [
            ...$this->validated(),
            ...$this->relatedItemsData(),
            'faq' => $this->questions(),
            'published_at' => $this->publishedAt(),
        ];
    }
}
