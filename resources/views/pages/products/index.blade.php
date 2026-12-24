<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\View\Excerpt;
use App\View\ImageSize;
use App\View\PageTitle;
use App\View\SiteSettings;
use App\View\StructuredData;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    /**
     * Questions visitors ask while choosing between the products.
     *
     * @var array<int, array{question: string, answer: string}>
     */
    public const QUESTIONS = [
        ['question' => 'מה ההבדל בין מכשיר הדרכה לבין פתרון לסמארטפון?', 'answer' => 'מכשיר הדרכה הוא ציוד ייעודי שהאתר מחלק למבקרים, עם התוכן כבר בתוכו והפעלה פשוטה. פתרון לסמארטפון מאפשר למבקרים להאזין בטלפון שלהם, גם דרך הדפדפן וללא הורדת אפליקציה. יש אתרים שמשלבים בין השניים, כדי שכל מבקר יקבל את התוכן בדרך שנוחה לו.'],
        ['question' => 'מתי כדאי לבחור מערכת שמע לקבוצות?', 'answer' => 'כשמדריך מוביל קבוצה במרחב פתוח או בסביבה רועשת. המדריך מדבר למשדר והמשתתפים שומעים אותו באוזניות, כך שכולם שומעים בבירור גם מרחוק, בלי שהמדריך יצטרך להרים את הקול ובלי להפריע למבקרים אחרים.'],
        ['question' => 'האם אפשר להציע את התוכן בכמה שפות?', 'answer' => 'כן. המערכות מאפשרות להציע הדרכה ותוכן במגוון שפות, כך שמבקרים מארצות שונות יכולים לעבור את אותו סיור, כל אחד בשפה שלו.'],
        ['question' => 'האם המוצרים מתאימים למבקרים עם מוגבלות?', 'answer' => 'אפשר להתאים את המערכות ואת התוכן למבקרים עם צרכים שונים בתחומי השמיעה, הראייה והקוגניציה, כדי שהביקור יהיה נגיש לכמה שיותר אנשים.'],
        ['question' => 'איך יודעים איזה מוצר מתאים לנו?', 'answer' => 'זה תלוי באופי הביקור, בגודל הקבוצות, בשפות הנדרשות וברמת הרעש באתר. ספרו לנו על האתר ועל המבקרים שלכם בשיחת ייעוץ ללא עלות, ונמליץ על המוצר או על השילוב שמתאים לכם.'],
    ];

    #[Url(as: 'q')]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Follow the order of the categories and put products without one last.
     */
    #[Computed]
    public function products(): LengthAwarePaginator
    {
        return Product::query()
            ->with('category')
            ->when(trim($this->search) !== '', function ($query): void {
                $search = trim($this->search);

                $query->where(function ($query) use ($search): void {
                    $query->where('heading', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByRaw('product_category_id is null')
            ->orderBy(ProductCategory::select('sort_order')->whereColumn('product_categories.id', 'products.product_category_id'))
            ->orderBy('product_category_id')
            ->latest()
            ->paginate(9)
            ->withPath(route('products.all'))
            ->appends(array_filter(['q' => trim($this->search)]));
    }

    #[Computed]
    public function intro(): string
    {
        return (SiteSettings::all()['products_intro'] ?? null)
            ?: 'כאן תמצאו מכשירי הדרכה, פתרונות לסמארטפון, אוזניות ורמקולים למוזיאונים, לאתרי תיירות ולמרכזי מבקרים. כל קבוצה מתאימה לאופי ביקור אחר, כדי שתוכלו להגיע מהר לפתרון הנכון לאתר שלכם.';
    }

    public function render(): View
    {
        $description = 'מדריכים קוליים, נגנים עם אוזניות מובנות, טאבלטים, פתרונות לסמארטפון, אוזניות ורמקולים כיווניים למוזיאונים, לאתרי תיירות ולמרכזי מבקרים.';

        return $this->view()->title(PageTitle::numbered('המוצרים שלנו | מערכות הדרכה קולית ואוזניות למוזיאונים', $this->getPage()))->layoutData([
            'socialTitle' => 'המוצרים שלנו | '.SiteSettings::siteName(),
            'description' => PageTitle::numbered($description, $this->getPage()),
            'keywords' => 'מערכות הדרכה קולית, מדריך קולי למוזיאונים, אוזניות למערכות הדרכה',
            'schema' => [
                StructuredData::webPage('מוצרים', $description, 'CollectionPage', [
                    'mainEntity' => StructuredData::productList($this->products->items()),
                ]),
                StructuredData::breadcrumbs([['מוצרים', url()->current()]]),
            ],
        ]);
    }
};
?>

<div>
    <section class="products" dir="rtl">
        <div class="container">
            <div class="product-heading">
                <div>
                    <h1>המוצרים שלנו</h1>
                    <nav aria-label="נתיב ניווט"><ol class="breadcrumb"><li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li><li class="breadcrumb-divider" aria-hidden="true"></li><li class="breadcrumb-item active" aria-current="page">מוצרים</li></ol></nav>
                </div>
                <div class="product-search">
                    <input type="search" class="form-control form-control-lg" wire:model.live.debounce.300ms="search" placeholder="חיפוש לפי שם מוצר..." autocomplete="off" aria-label="חיפוש מוצרים">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </div>
            </div>

            <div class="products-intro">
                <p>{{ $this->intro }}</p>
                <p>לא בטוחים מה מתאים לכם? <a href="{{ route('contact.index') }}" wire:navigate>דברו איתנו לייעוץ חינם</a></p>
            </div>

            <div wire:loading.class="opacity-50" wire:target="search">
                <div class="products-results">
                    @forelse ($this->products->groupBy('product_category_id') as $categoryId => $products)
                        <section class="products-group" id="category-{{ $categoryId ?: 'other' }}" wire:key="group-{{ $categoryId ?: 'other' }}">
                            <h2>{{ $products->first()->category?->name ?? 'פתרונות נוספים' }}</h2>
                            @if (filled($products->first()->category?->description))
                                <p class="products-group-intro">{{ $products->first()->category->description }}</p>
                            @endif
                            <ul class="list-unstyled m-0">
                                @foreach ($products as $product)
                                    <li class="products-item" wire:key="product-{{ $product->id }}">
                                        <div class="row g-12 align-items-center">
                                            <div class="md:col-7 order-2 md:order-1">
                                                <h3>{{ $product->heading }}</h3>
                                                <p>{{ Excerpt::fromHtml($product->description, 150) }}</p>
                                                <div class="text-center md:text-start">
                                                    <a href="{{ route('products.show_detail', $product) }}" class="button button-primary" aria-label="למידע נוסף על {{ $product->heading }}" wire:navigate>למידע נוסף <i class="bi bi-arrow-left-short" aria-hidden="true"></i></a>
                                                </div>
                                            </div>
                                            <div class="md:col-5 order-1 md:order-2">
                                                <div class="product-image mx-auto text-center">
                                                    <img src="{{ asset($product->image) }}" {{ ImageSize::attributes($product->image) }} alt="{{ $product->heading }}" loading="lazy">
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @empty
                        <p class="text-center fg-secondary py-7">לא נמצאו מוצרים</p>
                    @endforelse
                </div>

                @if ($this->products->hasPages())
                    <div class="d-flex justify-content-center mt-12">
                        {{ $this->products->links('frontend.pagination.livewire-bootstrap-five') }}
                    </div>
                @endif
            </div>
        </div>
    </section>

    <x-frontend.faq title="שאלות על בחירת המוצר" :items="$this::QUESTIONS" />
</div>
