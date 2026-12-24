<?php

use App\Models\Accessibility;
use App\View\Excerpt;
use App\View\ImageSize;
use App\View\SiteSettings;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;

new class extends Component
{
    /** Shown until RSF saves its own texts under Admin > Settings. */
    private const DRAFT = [
        'accessibility_title' => 'פתרונות נגישות למוזיאונים ולאתרי מבקרים',
        'accessibility_intro' => "אנחנו עוזרים למוזיאונים, לאתרי מורשת ולמרכזי מבקרים להנגיש את התכנים שלהם לקהל רחב ומגוון.\nהנגשה אינה רק טכנולוגיה: אנחנו מתאימים את התוכן לסוגי המוגבלויות השונים, ובוחרים יחד איתכם את המערכת שמתאימה לקהל, לתוכן ולתנאי השטח.",
        'accessibility_solutions' => "תיאור קולי: תכנים מותאמים למבקרים עיוורים ולקויי ראייה.\nמערכות שמע נגישות: שמיעה ברורה, כולל התאמות למבקרים עם לקויות שמיעה.\nהתאמות קוגניטיביות: פישוט והנגשה של התוכן, כך שיהיה ברור לקהלים מגוונים.\nפתרונות לסמארטפון: כל מבקר צורך את התוכן בטלפון שלו, בהתאם לצרכיו.",
    ];

    /**
     * @return array{title: string, intro: array<int, string>, solutions: array<int, array{title: string, text: string}>}
     */
    private function content(): array
    {
        $settings = SiteSettings::all();
        $text = fn (string $key): string => filled($settings[$key] ?? null) ? $settings[$key] : self::DRAFT[$key];

        return [
            'title' => $text('accessibility_title'),
            'intro' => $this->lines($text('accessibility_intro')),
            'solutions' => array_map(fn (string $line): array => [
                'title' => trim(Str::before($line, ':')),
                'text' => str_contains($line, ':') ? trim(Str::after($line, ':')) : '',
            ], $this->lines($text('accessibility_solutions'))),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function lines(string $text): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/\R/u', $text))));
    }

    public function render(): View
    {
        $content = $this->content();
        $description = Excerpt::fromHtml(e(implode(' ', $content['intro'])), 155);

        return $this->view([
            'content' => $content,
            'accessibilities' => Accessibility::latest()->paginate(9),
        ])->title($content['title'])->layoutData([
            'socialTitle' => $content['title'].' | '.SiteSettings::siteName(),
            'description' => $description,
            'keywords' => 'נגישות במוזיאונים, הנגשת תכנים, פתרונות נגישות',
            'schema' => [
                StructuredData::webPage($content['title'], $description, 'CollectionPage'),
                StructuredData::breadcrumbs([['נגישות', url()->current()]]),
            ],
        ]);
    }
};
?>

<div>
    <section class="accessibility-section" dir="rtl">
        <div class="container">
            <div class="section-top">
                <div>
                    <h1>{{ $content['title'] }}</h1>
                    <nav aria-label="נתיב ניווט" class="mt-3">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a>
                            </li>
                            <li class="breadcrumb-divider" aria-hidden="true"></li>
                            <li class="breadcrumb-item active" aria-current="page">נגישות</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="accessibility-intro">
                @foreach ($content['intro'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
                <a href="{{ route('contact.index') }}" class="button button-primary" wire:navigate>לתיאום ייעוץ בנושא נגישות</a>
            </div>

            <div class="home-overview accessibility-solutions">
                <h2>הפתרונות שלנו</h2>
                <div class="advantages">
                    @foreach ($content['solutions'] as $solution)
                        <div class="advantage">
                            <i class="bi bi-check2-circle" aria-hidden="true"></i>
                            <h3>{{ $solution['title'] }}</h3>
                            <p>{{ $solution['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <h2 class="accessibility-articles-title">מאמרים ופרויקטים בתחום הנגישות</h2>
            <div class="row g-7">
                @forelse ($accessibilities as $item)
                    <div class="md:col-6 lg:col-4">
                        <div class="accessibility-card">
                            @if ($item->image)
                                <img src="{{ asset($item->image) }}" {{ ImageSize::attributes($item->image) }} alt="{{ $item->heading }}" class="accessibility-card-image" loading="lazy">
                            @else
                                <div class="accessibility-card-image-placeholder"></div>
                            @endif
                            <div class="accessibility-card-body">
                                <h3 class="accessibility-card-title">{{ $item->heading }}</h3>
                                @if ($item->description)
                                    <p class="accessibility-card-excerpt">
                                        {{ Excerpt::fromHtml($item->description, 120) }}
                                    </p>
                                @endif
                                <a href="{{ route('accessibility.show_detail', $item) }}" class="button button-primary accessibility-card-link" aria-label="לקריאת המאמר: {{ $item->heading }}" wire:navigate>
                                    לקריאת המאמר
                                    <i class="bi bi-arrow-left-short" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center fg-secondary py-12">לא נמצאו פריטי נגישות</div>
                @endforelse
            </div>

            @if ($accessibilities->hasPages())
                <div class="d-flex justify-content-center mt-12">
                    {{ $accessibilities->links('frontend.pagination.bootstrap-five') }}
                </div>
            @endif
        </div>
    </section>
</div>
