<?php

namespace App\View;

use App\Enums\PageSchemaType;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\TeamMember;
use DOMDocument;
use DOMElement;

/**
 * Builds the schema.org nodes printed as JSON-LD on the public pages.
 */
class StructuredData
{
    private const string COMPANY_LEGAL_NAME = 'אר.אס.אף ישראל (אי. וי.) בע"מ';

    private const string FOUNDING_YEAR = '2008';

    /**
     * Other spellings people search for.
     *
     * @var array<int, string>
     */
    private const array ALTERNATE_NAMES = ['RSF Israel', 'RSF-Israel', 'אר.אס.אף ישראל'];

    /**
     * Tells the company apart from other organisations called RSF, for search engines and AI assistants.
     */
    public const string ENGLISH_DESCRIPTION = 'RSF Israel AV is an Israeli company that supplies audio guides, multimedia guides, visitor apps and AI simultaneous translation to museums, visitor centers, heritage sites and events.';

    /**
     * What the company works on, so search engines and AI assistants can match it to questions.
     *
     * @var array<int, string>
     */
    private const array KNOWS_ABOUT = [
        'מדריך קולי', 'אודיו גייד', 'Audio guide', 'מערכות הדרכה קולית', 'הדרכה בסמארטפון',
        'תרגום סימולטני', 'AI simultaneous translation', 'אוזניות', 'הפקת תוכן רב-לשוני',
        'נגישות במוזיאונים', 'חוויית מבקר', 'Museums', 'Visitor centers', 'Heritage sites',
        'Museum audio guides', 'Multimedia guides', 'Tour guide systems', 'Visitor experience', 'Audio guide rental',
    ];

    /**
     * @param  array<string, string|null>  $settings
     * @return array<string, mixed>
     */
    public static function organization(array $settings): array
    {
        $phone = $settings['contact_phone'] ?? null;
        $email = $settings['contact_email'] ?? null;

        return self::filled([
            '@type' => 'Organization',
            '@id' => self::organizationId(),
            'name' => SiteSettings::siteName(),
            'alternateName' => self::ALTERNATE_NAMES,
            'legalName' => self::COMPANY_LEGAL_NAME,
            'url' => url('/'),
            'logo' => filled($settings['site_logo'] ?? null) ? asset($settings['site_logo']) : null,
            'description' => Excerpt::fromHtml($settings['site_description'] ?? '', 300),
            'disambiguatingDescription' => self::ENGLISH_DESCRIPTION,
            'foundingDate' => self::FOUNDING_YEAR,
            'email' => $email,
            'telephone' => filled($phone) ? self::internationalPhone($phone) : null,
            'address' => self::filled([
                '@type' => 'PostalAddress',
                'addressLocality' => $settings['contact_address'] ?? null,
                'addressCountry' => 'IL',
            ]),
            'areaServed' => ['@type' => 'Country', 'name' => 'Israel'],
            'knowsAbout' => self::KNOWS_ABOUT,
            'contactPoint' => filled($phone) || filled($email) ? self::filled([
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'telephone' => filled($phone) ? self::internationalPhone($phone) : null,
                'email' => $email,
                'areaServed' => 'IL',
                'availableLanguage' => ['Hebrew', 'English'],
            ]) : null,
            'sameAs' => self::companyProfiles($settings),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function website(): array
    {
        return self::filled([
            '@type' => 'WebSite',
            '@id' => self::websiteId(),
            'url' => url('/'),
            'name' => SiteSettings::siteName(),
            'alternateName' => self::ALTERNATE_NAMES,
            'inLanguage' => ['he', 'en'],
            'publisher' => ['@id' => self::organizationId()],
        ]);
    }

    /**
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    public static function webPage(string $name, ?string $description = null, string $type = 'WebPage', array $extra = []): array
    {
        return self::filled([
            '@type' => $type,
            '@id' => url()->current().'#webpage',
            'url' => url()->current(),
            'name' => trim($name),
            'description' => $description,
            'inLanguage' => 'he',
            'isPartOf' => ['@id' => self::websiteId()],
            ...$extra,
        ]);
    }

    /**
     * Choose the node that matches the type selected for an editable page.
     *
     * @return array<string, mixed>
     */
    public static function page(Page $page): array
    {
        $name = $page->title;
        $description = $page->meta_description ?: Excerpt::fromHtml($page->content, 160);
        $questions = match (true) {
            $page->schema_type !== PageSchemaType::FAQ => [],
            filled($page->faq) => self::faq($page->faq)['mainEntity'],
            default => self::questions($page->content),
        };

        return match (true) {
            $questions !== [] => self::webPage($name, $description, 'FAQPage', ['mainEntity' => $questions]),
            $page->schema_type === PageSchemaType::ABOUT => self::webPage($name, $description, 'AboutPage', [
                'mainEntity' => ['@id' => self::organizationId()],
            ]),
            $page->schema_type === PageSchemaType::SERVICE => self::webPage($name, $description, extra: [
                'mainEntity' => self::service($name, $description, $page->image),
            ]),
            default => self::webPage($name, $description),
        };
    }

    /**
     * @return array<string, mixed>
     */
    public static function service(string $name, ?string $description = null, ?string $image = null): array
    {
        return self::filled([
            '@type' => 'Service',
            '@id' => url()->current().'#service',
            'name' => $name,
            'description' => $description,
            'url' => url()->current(),
            'image' => filled($image) ? asset($image) : null,
            'provider' => ['@id' => self::organizationId()],
        ]);
    }

    /**
     * Prices and reviews are left out because the site does not publish them.
     *
     * @return array<string, mixed>
     */
    public static function product(Product $product): array
    {
        return self::filled([
            '@type' => 'Product',
            '@id' => url()->current().'#product',
            'name' => $product->heading,
            'description' => $product->meta_description ?: Excerpt::fromHtml($product->description, 160),
            'category' => $product->category?->name,
            'image' => array_map(asset(...), [$product->image, ...($product->gallery ?? [])]),
            'url' => url()->current(),
        ]);
    }

    /**
     * The products shown on a list page, each pointing at the Product node on its own page.
     *
     * @param  iterable<int, Product>  $products
     * @return array<string, mixed>
     */
    public static function productList(iterable $products): array
    {
        $items = [];

        foreach ($products as $product) {
            $url = route('products.show_detail', $product);

            $items[] = [
                '@type' => 'ListItem',
                'position' => count($items) + 1,
                'item' => self::filled([
                    '@type' => 'Product',
                    '@id' => $url.'#product',
                    'name' => $product->heading,
                    'description' => $product->meta_description ?: Excerpt::fromHtml($product->description, 160),
                    'category' => $product->category?->name,
                    'image' => filled($product->image) ? asset($product->image) : null,
                    'url' => $url,
                ]),
            ];
        }

        return [
            '@type' => 'ItemList',
            'numberOfItems' => count($items),
            'itemListElement' => $items,
        ];
    }

    /**
     * The company is the author while the article has no named author on the page.
     *
     * @return array<string, mixed>
     */
    public static function blogPosting(Blog $blog): array
    {
        return self::filled([
            '@type' => 'BlogPosting',
            '@id' => url()->current().'#article',
            'headline' => $blog->heading,
            'description' => $blog->meta_description ?: Excerpt::fromHtml($blog->description, 160),
            'image' => asset($blog->image),
            'datePublished' => ($blog->published_at ?? $blog->created_at)?->toIso8601String(),
            'dateModified' => $blog->updated_at?->toIso8601String(),
            'keywords' => $blog->tags->pluck('name')->implode(', '),
            'inLanguage' => 'he',
            'mainEntityOfPage' => url()->current(),
            'author' => (($author = $blog->publicAuthor()) instanceof TeamMember)
                ? ['@type' => 'Person', '@id' => self::personId($author), 'name' => $author->name, 'url' => route('authors.show', $author)]
                : ['@id' => self::organizationId()],
            'publisher' => ['@id' => self::organizationId()],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function profilePage(TeamMember $member): array
    {
        return self::webPage($member->name, $member->summary, 'ProfilePage', [
            'mainEntity' => self::filled([
                '@type' => 'Person',
                '@id' => self::personId($member),
                'name' => $member->name,
                'jobTitle' => $member->role,
                'description' => $member->summary,
                'image' => filled($member->photo) ? asset($member->photo) : null,
                'url' => route('authors.show', $member),
                'email' => $member->email,
                'telephone' => filled($member->phone) ? self::internationalPhone($member->phone) : null,
                'knowsAbout' => $member->expertiseList(),
                'sameAs' => array_filter([$member->linkedin_url]),
                'worksFor' => ['@id' => self::organizationId()],
            ]),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function project(Project $project): array
    {
        return self::filled([
            '@type' => 'CreativeWork',
            '@id' => url()->current().'#project',
            'name' => $project->title,
            'description' => $project->meta_description ?: Excerpt::fromHtml($project->description, 160),
            'image' => asset($project->image),
            'url' => url()->current(),
            'inLanguage' => 'he',
            'contributor' => ['@id' => self::organizationId()],
        ]);
    }

    /**
     * Describe a block of questions shown inside a page that has another main subject.
     *
     * @param  array<int, array{question: string, answer: string}>  $items
     * @return array<string, mixed>
     */
    public static function faq(array $items): array
    {
        return [
            '@type' => 'FAQPage',
            '@id' => url()->current().'#faq',
            'inLanguage' => 'he',
            'isPartOf' => ['@id' => self::websiteId()],
            'mainEntity' => array_map(fn (array $item): array => self::question($item['question'], $item['answer']), array_values($items)),
        ];
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $items  Name and URL of each level below the homepage
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $items): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect([['דף הבית', url('/')], ...$items])
                ->map(fn (array $item, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $item[0],
                    'item' => $item[1],
                ])
                ->all(),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $nodes
     */
    public static function toJson(array $nodes): string
    {
        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => $nodes],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR,
        );
    }

    /**
     * Read questions from headings that end with a question mark; the answer is the
     * content up to the next heading.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function questions(?string $html): array
    {
        if (blank($html)) {
            return [];
        }

        $document = new DOMDocument;
        $previousErrorMode = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><body>'.$html.'</body>');
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);

        $answers = [];
        $question = null;

        foreach ($document->getElementsByTagName('body')->item(0)->childNodes ?? [] as $node) {
            if ($node instanceof DOMElement && preg_match('/^h[1-6]$/', $node->tagName)) {
                $heading = Excerpt::fromHtml(e($node->textContent), PHP_INT_MAX);
                $question = str_ends_with($heading, '?') ? $heading : null;

                continue;
            }

            if ($question !== null) {
                $answers[$question] = ($answers[$question] ?? '').' '.$document->saveHTML($node);
            }
        }

        return collect($answers)
            ->map(fn (string $answer): string => Excerpt::fromHtml($answer, PHP_INT_MAX))
            ->filter()
            ->map(fn (string $answer, string $question): array => self::question($question, $answer))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private static function question(string $question, string $answer): array
    {
        return [
            '@type' => 'Question',
            'name' => $question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
        ];
    }

    /**
     * Personal LinkedIn profiles describe a person, not the company.
     *
     * @param  array<string, string|null>  $settings
     * @return array<int, string>
     */
    private static function companyProfiles(array $settings): array
    {
        return collect(['facebook_url', 'instagram_url', 'linkedin_url', 'twitter_url'])
            ->map(fn (string $key): ?string => $settings[$key] ?? null)
            ->filter(fn (?string $url): bool => filled($url) && ! str_contains($url, 'linkedin.com/in/'))
            ->values()
            ->all();
    }

    private static function personId(TeamMember $member): string
    {
        return route('authors.show', $member).'#person';
    }

    private static function internationalPhone(string $phone): string
    {
        $digits = (string) preg_replace('/\D+/', '', $phone);

        return '+'.(str_starts_with($digits, '0') ? '972'.substr($digits, 1) : $digits);
    }

    private static function organizationId(): string
    {
        return url('/').'#organization';
    }

    private static function websiteId(): string
    {
        return url('/').'#website';
    }

    /**
     * @param  array<string, mixed>  $node
     * @return array<string, mixed>
     */
    private static function filled(array $node): array
    {
        return array_filter($node, filled(...));
    }
}
