<?php

use App\Models\Accessibility;
use App\View\Excerpt;
use App\View\ImageSize;
use App\View\NextInLine;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public Accessibility $accessibility;

    /**
     * @return Collection<int, Accessibility>
     */
    #[Computed]
    public function otherArticles(): Collection
    {
        return NextInLine::after(Accessibility::query()->latest()->orderByDesc('id'), $this->accessibility);
    }

    public function render(): View
    {
        $title = $this->accessibility->meta_title ?: $this->accessibility->heading;
        $description = $this->accessibility->meta_description ?: Excerpt::fromHtml($this->accessibility->description, 160);

        return $this->view()->title($title)->layoutData([
            'description' => $description,
            'image' => $this->accessibility->image,
            'type' => 'website',
            'keywords' => $this->accessibility->tags->pluck('name')->implode(', '),
            'schema' => [
                StructuredData::webPage($this->accessibility->heading, $description, extra: ['primaryImageOfPage' => asset($this->accessibility->image)]),
                StructuredData::breadcrumbs([['נגישות', route('accessibility.index')], [$this->accessibility->heading, url()->current()]]),
            ],
        ]);
    }
};
?>

<div>
    <section class="product-details-page article-page" dir="rtl">
        <div class="container">
            <h1>{{ $accessibility->heading }}</h1>

            <nav aria-label="נתיב ניווט">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('accessibility.index') }}" wire:navigate>נגישות</a></li>
                    <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $accessibility->heading }}</li>
                </ol>
            </nav>

            <div class="article-content">
                <div class="product-details-image">
                    <img fetchpriority="high" src="{{ asset($accessibility->image) }}" {{ ImageSize::attributes($accessibility->image) }} alt="{{ $accessibility->heading }}" title="{{ $accessibility->heading }}">
                </div>

                <x-frontend.rich-content class="product-details-content" :html="$accessibility->description" />
            </div>
        </div>
    </section>

    <x-frontend.content-cards title="עוד בנושא נגישות" :more-url="route('accessibility.index')" more-label="לכל פתרונות הנגישות"
        :items="$this->otherArticles->map(fn (Accessibility $article): array => [
            'title' => (string) $article->heading,
            'url' => route('accessibility.show_detail', $article),
            'image' => $article->image,
            'text' => $article->meta_description ?: Excerpt::fromHtml($article->description, 110),
        ])->all()" />
</div>
