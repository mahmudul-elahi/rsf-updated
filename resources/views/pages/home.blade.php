<?php

use App\Enums\ClientType;
use App\Models\Client;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\View\Excerpt;
use App\View\HomepageContent;
use App\View\ImageSize;
use App\View\SiteSettings;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        $settings = SiteSettings::all();
        $linkedPages = Page::whereIn('slug', ['השכרת-מערכות', 'חוויית-מבקר'])->get()->keyBy('slug');

        return $this->view([
            'homepage' => HomepageContent::from($settings),
            'heroImage' => HomepageContent::heroImage($settings),
            'products' => Product::latest()->take(3)->get(),
            'projects' => Project::orderByDesc('is_featured')->latest()->take(3)->get(),
            'rentalPage' => $linkedPages->get('השכרת-מערכות'),
            'visitorPage' => $linkedPages->get('חוויית-מבקר'),
            'clients' => Client::ordered()->where('type', ClientType::CLIENT)->get(),
        ])->layoutData([
            'preloadImage' => HomepageContent::heroImage($settings),
            'schema' => [
                StructuredData::webPage(($settings['seo_title'] ?? null) ?: SiteSettings::siteName(), $settings['seo_description'] ?? null, extra: [
                    'about' => ['@id' => url('/').'#organization'],
                ]),
            ],
            'showProjects' => false,
        ]);
    }
};
?>

<div>
    <section class="hero" dir="rtl">
        <div class="bg" style="background-image: url('{{ asset($heroImage) }}')">
            <div class="hero-overlay"></div>
            <div class="container position-relative">
                <div class="hero-text">
                    <h1>{{ $homepage['hero_title'] }}</h1>
                    <p>{{ $homepage['hero_subtitle'] }}</p>
                    <div class="hero-actions">
                        <a class="button button-light" href="{{ route('contact.index') }}" wire:navigate>{{ $homepage['consultation_label'] }}</a>
                        <a class="button button-ghost" href="{{ route('products.all') }}" wire:navigate>{{ $homepage['solutions_label'] }}</a>
                    </div>
                </div>
            </div>
        </div>

        @if ($homepage['statistics'] !== [])
            <div class="stats-strip">
                <dl class="container">
                    @foreach ($homepage['statistics'] as $statistic)
                        <div class="stat">
                            <dt>{{ $statistic['label'] }}</dt>
                            <dd><bdi @if (! preg_match('/\p{Hebrew}/u', $statistic['value'])) dir="ltr" @endif>{{ $statistic['value'] }}</bdi></dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif
    </section>

    <x-frontend.client-logos :title="$homepage['clients_title']" :clients="$clients" />

    @if ($projects->isNotEmpty())
        <section class="home-projects" dir="rtl">
            <div class="container">
                <div class="product-heading">
                    <h2>פרויקטים</h2>
                    <a class="button button-outline-primary" href="{{ route('projects.all') }}" wire:navigate>לכל הפרויקטים</a>
                </div>

                <div class="home-projects-list swiper" aria-label="פרויקטים נבחרים">
                    <div class="swiper-wrapper">
                    @foreach ($projects as $project)
                        <a href="{{ route('projects.show_detail', $project) }}" class="home-project swiper-slide" wire:key="home-project-{{ $project->id }}" wire:navigate>
                            <img src="{{ asset($project->image) }}" {{ ImageSize::attributes($project->image) }} alt="" loading="lazy">
                            <h3>{{ $project->title }}</h3>
                            <p>{{ $project->meta_description ?: Excerpt::fromHtml($project->description, 160) }}</p>
                        </a>
                    @endforeach
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>
    @endif

    @if ($homepage['summary'] !== '' || $homepage['advantages'] !== [])
        <section class="home-overview home-why" dir="rtl">
            <div class="container">
                @if ($homepage['summary'] !== '')
                    <p class="home-summary">{{ $homepage['summary'] }}</p>
                @endif

                @if ($homepage['advantages'] !== [])
                    <div class="home-split">
                        <h2>{{ $homepage['advantages_title'] }}</h2>
                        <div class="home-why-list">
                            @foreach ($homepage['advantages'] as $advantage)
                                <div>
                                    <h3>{{ $advantage['title'] }}</h3>
                                    <p>{{ $advantage['text'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    <section class="products products-home" dir="rtl">
        <div class="container">
            <div class="product-heading">
                <h2>מוצרים</h2>
                <a class="button button-outline-primary" href="{{ route('products.all') }}" wire:navigate>לכל המוצרים</a>
            </div>

            <div class="row g-7">
                @forelse ($products as $product)
                    <div class="md:col-4">
                        <div class="product-card">
                            <div class="product-card-image">
                                <img src="{{ asset($product->image) }}" {{ ImageSize::attributes($product->image) }} alt="{{ $product->heading }}" loading="lazy">
                            </div>
                            <h3>{{ $product->heading }}</h3>
                            <p>{{ $product->summary ?: Excerpt::fromHtml($product->description, 110) }}</p>
                            <a href="{{ route('products.show_detail', $product) }}" class="button button-outline-primary" aria-label="למידע נוסף על {{ $product->heading }}" wire:navigate>למידע נוסף <i class="bi bi-arrow-left-short" aria-hidden="true"></i></a>
                        </div>
                    </div>
                @empty
                    <p class="text-center fg-secondary">לא נמצאו מוצרים זמינים.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="nav-iteam-list mb-0" dir="rtl">
        <div class="container">
            <div class="row g-7">
                <div class="md:col-6">
                    <div class="item item-1">
                        <a href="{{ route('accessibility.index') }}" class="full-href" wire:navigate>
                            <div class="d-flex align-items-center justify-content-between w-100">
                                <span class="tile-title">נגישות לאנשים עם <br>מוגבלות</span>

                                <div class="button-rounded button-rounded-primary">
                                    <i class="bi bi-arrow-left-short"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="md:col-6">
                    <div class="d-flex flex-column justify-content-between h-100 w-100">
                        @if ($visitorPage)
                            <div class="item item-2 item-visitors">
                                <a href="{{ route('pages.show_detail', $visitorPage) }}" class="full-href" wire:navigate>
                                    <div class="d-flex align-items-end justify-content-between w-100">
                                        <span class="tile-title">חוויית המבקר</span>

                                        <div class="button-rounded button-rounded-sm button-rounded-primary">
                                            <i class="bi bi-arrow-left-short"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endif

                        <div class="item item-3">
                            <a href="{{ $rentalPage ? route('pages.show_detail', $rentalPage) : '#' }}" class="full-href" @if ($rentalPage) wire:navigate @endif>
                                <div class="d-flex align-items-end justify-content-between w-100">
                                    <span class="tile-title">השכרת מערכות</span>

                                    <div class="button-rounded button-rounded-sm button-rounded-primary">
                                        <i class="bi bi-arrow-left-short"></i>
                                    </div>
                                </div>
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-frontend.faq class="home-faq" style="--faq-rows: {{ count($homepage['faq']) }}" :title="$homepage['faq_title']" :items="$homepage['faq']" />
</div>
