<?php

namespace App\View;

use App\Enums\PageSchemaType;
use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\TeamMember;
use Illuminate\Support\Collection;

/**
 * The site's /llms.txt: a short Markdown summary of the company and links to its pages, for AI assistants.
 *
 * Follows the llms.txt proposal (https://llmstxt.org): a title, a one-paragraph summary, key facts,
 * then sections of links, each with a short description. Every entry comes from the content in the admin.
 */
class LlmsTxt
{
    private const int DESCRIPTION_LENGTH = 200;

    public static function render(): string
    {
        $settings = SiteSettings::all();
        $organization = StructuredData::organization($settings);

        $sections = [
            'מוצרים (Products)' => self::products(),
            'שירותים (Services)' => self::pages(fn (Page $page): bool => $page->schema_type === PageSchemaType::SERVICE),
            'על החברה (About)' => self::about(),
            'מאמרים (Articles)' => self::articles(),
            'פתרונות נגישות (Accessibility solutions)' => self::accessibility(),
            'Optional' => self::optional(),
        ];

        return collect([
            '# '.$organization['name'],
            '> '.($organization['description'] ?? ''),
            StructuredData::ENGLISH_DESCRIPTION,
            self::facts($organization, $settings),
            ...collect($sections)
                ->filter(fn (array $links): bool => $links !== [])
                ->map(fn (array $links, string $heading): string => "## {$heading}\n\n".implode("\n", $links)),
        ])->filter()->implode("\n\n")."\n";
    }

    /**
     * @param  array<string, mixed>  $organization
     * @param  array<string, string|null>  $settings
     */
    private static function facts(array $organization, array $settings): string
    {
        return collect([
            'Legal name' => $organization['legalName'] ?? null,
            'Founded' => $organization['foundingDate'] ?? null,
            'Location' => filled($settings['contact_address'] ?? null) ? $settings['contact_address'].', Israel' : 'Israel',
            'Serves' => 'Museums, heritage and tourism sites, visitor centers, conferences and events across Israel',
            'Website language' => 'Hebrew, with an English overview',
            'English page' => route('english.index'),
            'Phone' => $organization['telephone'] ?? null,
            'Email' => $organization['email'] ?? null,
            'WhatsApp' => $settings['whatsapp_number'] ?? null,
            'Contact page' => route('contact.index'),
        ])->filter()->map(fn (string $value, string $label): string => "- {$label}: {$value}")->implode("\n");
    }

    /**
     * @return array<int, string>
     */
    private static function products(): array
    {
        return Product::query()
            ->with('category')
            ->orderByRaw('product_category_id is null')
            ->latest()
            ->get()
            ->sortBy(fn (Product $product): int => $product->category->sort_order ?? PHP_INT_MAX)
            ->map(fn (Product $product): string => self::link(
                $product->heading.($product->category ? " ({$product->category->name})" : ''),
                route('products.show_detail', $product),
                $product->meta_description ?: ($product->summary ?: $product->description),
            ))
            ->values()
            ->all();
    }

    /**
     * @param  callable(Page): bool  $filter
     * @return array<int, string>
     */
    private static function pages(callable $filter): array
    {
        return self::publicPages()
            ->filter($filter)
            ->map(fn (Page $page): string => self::link($page->title, $page->url(), $page->meta_description ?: $page->content))
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private static function about(): array
    {
        $pages = self::pages(fn (Page $page): bool => in_array($page->schema_type, [PageSchemaType::ABOUT, PageSchemaType::FAQ], true));

        $authors = TeamMember::query()->published()->withProfile()->ordered()->get()
            ->map(fn (TeamMember $author): string => self::link($author->name, route('authors.show', $author), $author->summary))
            ->all();

        return [...$pages, ...$authors, self::link('Contact', route('contact.index'), 'Phone, email, WhatsApp and a consultation request form.')];
    }

    /**
     * @return array<int, string>
     */
    private static function articles(): array
    {
        return Blog::query()->published()->latest('published_at')->get()
            ->map(fn (Blog $blog): string => self::link($blog->heading, route('blogs.show_detail', $blog), $blog->meta_description ?: $blog->description))
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private static function accessibility(): array
    {
        return Accessibility::query()->latest()->get()
            ->map(fn (Accessibility $item): string => self::link((string) $item->heading, route('accessibility.show_detail', $item), $item->meta_description ?: $item->description))
            ->all();
    }

    /**
     * Past projects, landing pages and the remaining pages, which an assistant can skip when it is short of space.
     *
     * @return array<int, string>
     */
    private static function optional(): array
    {
        $projects = Project::query()->latest()->get()
            ->map(fn (Project $project): string => self::link('Project: '.$project->title, route('projects.show_detail', $project), $project->meta_description ?: $project->description))
            ->all();

        $otherPages = self::pages(fn (Page $page): bool => ! in_array($page->schema_type, [PageSchemaType::SERVICE, PageSchemaType::ABOUT, PageSchemaType::FAQ], true));

        return [
            ...$projects,
            self::link('Personal headsets', route('headsets.index'), 'Choosing personal headsets for schools, hospitals, training and visitor sites, with a request form for a quote.'),
            self::link('AI simultaneous translation', route('translate.index'), 'Simultaneous translation for conferences and events, with a request form for a quote.'),
            ...$otherPages,
        ];
    }

    /**
     * @return Collection<int, Page>
     */
    private static function publicPages(): Collection
    {
        return once(fn () => Page::query()->whereNull('redirect_to')->orderBy('id')->get());
    }

    private static function link(string $title, string $url, ?string $description): string
    {
        $description = Excerpt::fromHtml($description, self::DESCRIPTION_LENGTH);

        return '- ['.self::text($title).']('.$url.')'.($description !== '' ? ': '.self::text($description) : '');
    }

    /**
     * One line of plain text, without characters that would break the Markdown link.
     */
    private static function text(string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', str_replace(['[', ']'], ['(', ')'], html_entity_decode($text, ENT_QUOTES | ENT_HTML5))));
    }
}
