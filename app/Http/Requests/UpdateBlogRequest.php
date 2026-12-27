<?php

namespace App\Http\Requests;

use App\Models\Blog;
use App\View\ContentLink;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogRequest extends FormRequest
{
    use HandlesPublishDate, HandlesQuestions, HandlesRelatedItems;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:10240'],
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
     * The validated values ready to save, keeping the current questions when the form did not send any.
     *
     * @return array<string, mixed>
     */
    public function blogData(Blog $blog): array
    {
        $data = [
            ...$this->validated(),
            ...$this->relatedItemsData(),
            'published_at' => $this->publishedAt($blog->published_at),
        ];

        if ($this->has('faq')) {
            $data['faq'] = $this->questions();
        }

        return $data;
    }
}
