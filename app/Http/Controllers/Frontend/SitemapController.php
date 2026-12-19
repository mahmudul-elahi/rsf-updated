<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\TeamMember;
use DateTimeInterface;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/**
 * Lists every public page for search engines, with the date its content last changed and its main images.
 *
 * Dates come from the content itself, never from the time of the request, so search engines can trust them.
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $settingsChangedAt = $this->latest(Setting::max('updated_at'));
        $productsChangedAt = $this->latest(Product::max('updated_at'));
        $projectsChangedAt = $this->latest(Project::max('updated_at'));
        $articlesChangedAt = $this->latest(Blog::query()->published()->max('updated_at'), Blog::query()->published()->max('published_at'));

        $sitemap = Sitemap::create()
            ->add($this->url(route('home'), 1.0, $settingsChangedAt, $productsChangedAt, $projectsChangedAt))
            ->add($this->url(route('products.all'), 0.9, $productsChangedAt))
            ->add($this->url(route('projects.all'), 0.9, $projectsChangedAt))
            ->add($this->url(route('blogs.all'), 0.9, $articlesChangedAt))
            ->add($this->url(route('accessibility.index'), 0.8, $settingsChangedAt, $this->latest(Accessibility::max('updated_at'))))
            ->add($this->url(route('contact.index'), 0.8, $settingsChangedAt))
            ->add($this->url(route('headsets.index'), 0.8))
            ->add($this->url(route('translate.index'), 0.8));

        foreach (Product::select(['slug', 'heading', 'image', 'gallery', 'updated_at'])->cursor() as $product) {
            $sitemap->add($this->withImages(
                $this->url(route('products.show_detail', $product), 0.8, $product->updated_at),
                [$product->image, ...($product->gallery ?? [])],
                $product->heading,
            ));
        }

        foreach (Page::whereNull('redirect_to')->select(['id', 'slug', 'title', 'image', 'schema_type', 'redirect_to', 'updated_at'])->cursor() as $page) {
            $sitemap->add($this->withImages($this->url($page->url(), 0.7, $page->updated_at), [$page->image], $page->title));
        }

        foreach (Blog::query()->published()->select(['slug', 'heading', 'image', 'updated_at', 'published_at'])->cursor() as $blog) {
            $sitemap->add($this->withImages(
                $this->url(route('blogs.show_detail', $blog), 0.7, $blog->updated_at, $blog->published_at),
                [$blog->image],
                $blog->heading,
            ));
        }

        foreach (Project::select(['slug', 'title', 'image', 'updated_at'])->cursor() as $project) {
            $sitemap->add($this->withImages($this->url(route('projects.show_detail', $project), 0.6, $project->updated_at), [$project->image], $project->title));
        }

        foreach (Accessibility::select(['slug', 'heading', 'image', 'updated_at'])->cursor() as $accessibility) {
            $sitemap->add($this->withImages(
                $this->url(route('accessibility.show_detail', $accessibility), 0.6, $accessibility->updated_at),
                [$accessibility->image],
                (string) $accessibility->heading,
            ));
        }

        foreach (TeamMember::published()->withProfile()->select(['slug', 'name', 'photo', 'updated_at'])->cursor() as $author) {
            $sitemap->add($this->withImages($this->url(route('authors.show', $author), 0.6, $author->updated_at), [$author->photo], $author->name));
        }

        return response($sitemap->render(), 200, [
            'Content-Type' => 'application/xml',
        ]);
    }

    /**
     * A sitemap entry dated by the newest of the given changes, or undated when none is known.
     */
    private function url(string $address, float $priority, DateTimeInterface|string|null ...$changes): Url
    {
        $url = Url::create($address)->setPriority($priority);
        $changedAt = $this->latest(...$changes);

        return $changedAt instanceof Carbon ? $url->setLastModificationDate($changedAt) : $url;
    }

    /**
     * @param  array<int, string|null>  $images
     */
    private function withImages(Url $url, array $images, string $title): Url
    {
        foreach (array_unique(array_filter($images)) as $image) {
            if (! str_starts_with($image, 'http')) {
                $url->addImage(asset($image), title: $title);
            }
        }

        return $url;
    }

    private function latest(DateTimeInterface|string|null ...$dates): ?Carbon
    {
        return collect($dates)
            ->filter()
            ->map(fn (DateTimeInterface|string $date): Carbon => Date::parse($date))
            ->max();
    }
}
