<?php

use App\Enums\UserRole;
use App\Models\Blog;
use App\View\ContentLink;
use App\View\Excerpt;
use App\View\ImageSize;
use App\View\NextInLine;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public Blog $blog;

    /**
     * Drafts and scheduled articles stay hidden, except for the admin, who can preview them.
     */
    public function mount(): void
    {
        abort_unless($this->blog->isPublished() || auth()->user()?->hasRole(UserRole::ADMIN->value), 404);
    }

    /**
     * The items chosen in the admin, or the next articles when none were chosen.
     *
     * @return array<int, array{title: string, url: string, image: ?string, text: string}>
     */
    #[Computed]
    public function relatedItems(): array
    {
        return ContentLink::resolve($this->blog->related_items ?? []) ?: ContentLink::resolve(
            NextInLine::after(Blog::query()->published()->latest('published_at')->orderByDesc('id'), $this->blog)
                ->map(fn (Blog $blog): string => "blog:{$blog->id}")
                ->all(),
        );
    }

    public function render(): View
    {
        $title = $this->blog->meta_title ?: $this->blog->heading;
        $description = $this->blog->meta_description ?: Excerpt::fromHtml($this->blog->description, 160);

        return $this->view()->title($title)->layoutData([
            'description' => $description,
            'image' => $this->blog->image,
            'type' => 'article',
            'keywords' => $this->blog->tags->pluck('name')->implode(', '),
            'publishedAt' => $this->blog->published_at ?? $this->blog->created_at,
            'modifiedAt' => $this->blog->updated_at,
            'schema' => [
                StructuredData::blogPosting($this->blog),
                StructuredData::breadcrumbs([['בלוג', route('blogs.all')], [$this->blog->heading, url()->current()]]),
            ],
        ]);
    }
};
?>

<div>
    <section class="product-details-page article-page" dir="rtl">
        <div class="container">
            <h1>{{ $blog->heading }}</h1>

            <nav aria-label="נתיב ניווט">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('blogs.all') }}" wire:navigate>בלוג</a></li>
                    <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $blog->heading }}</li>
                </ol>
            </nav>

            @if ($author = $blog->publicAuthor())
                <p class="article-author">מאת <a href="{{ route('authors.show', $author) }}" rel="author" wire:navigate>{{ $author->name }}</a></p>
            @endif

            <div class="article-content">
                <div class="product-details-image">
                    <img fetchpriority="high" src="{{ asset($blog->image) }}" {{ ImageSize::attributes($blog->image) }} alt="{{ $blog->heading }}" title="{{ $blog->heading }}">
                </div>

                <x-frontend.rich-content class="blog-details-content" :html="$blog->description" />

                @if ($blog->client_website)
                    <a href="{{ $blog->client_website }}" class="button button-primary mt-7" target="_blank"
                        rel="noopener noreferrer">
                        מעבר לאתר
                        <i class="bi bi-arrow-left-short" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <x-frontend.faq title="שאלות נוספות בנושא" :items="$blog->faq ?? []" />

    <x-frontend.content-cards title="עוד בנושא" :more-url="route('blogs.all')" more-label="לכל המאמרים" :items="$this->relatedItems" />
</div>
