@extends('frontend.master')

@section('title', 'בלוג')

@section('meta')
    <meta name="description" content="מאמרים, טיפים ועדכונים בתחום פתרונות שמע, תרגום ומולטימדיה לאירועים ומוזיאונים.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="בלוג | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta property="og:description" content="מאמרים, טיפים ועדכונים בתחום פתרונות שמע, תרגום ומולטימדיה לאירועים ומוזיאונים.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="בלוג | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="twitter:description" content="מאמרים, טיפים ועדכונים בתחום פתרונות שמע, תרגום ומולטימדיה לאירועים ומוזיאונים.">
    <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
@endsection

@section('style')
    <style>
        .blog-section {
            padding: 60px 0;
            background: var(--BG);
        }

        .blog-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px 0 rgba(32, 95, 164, 0.07);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: box-shadow 0.2s;
        }

        .blog-card:hover {
            box-shadow: 0 6px 28px 0 rgba(32, 95, 164, 0.14);
        }

        .blog-card-image {
            width: 100%;
            aspect-ratio: 16/9;
            object-fit: cover;
        }

        .blog-card-body {
            padding: 20px 20px 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .blog-card-meta {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .blog-card-meta .badge-meta {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.78rem;
            color: var(--heading-color);
            background: var(--BG);
            border: 1px solid var(--Stroke);
            border-radius: 20px;
            padding: 3px 10px;
        }

        .blog-card-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--heading-color);
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .blog-card-excerpt {
            font-size: 0.9rem;
            color: var(--heading-color-2);
            margin-bottom: 20px;
            flex: 1;
            line-height: 1.6;
        }

        .blog-read-btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            background: var(--button-primary);
            color: #fff;
            transition: box-shadow 0.2s, opacity 0.2s;
        }

        .blog-read-btn:hover {
            box-shadow: 0px 25px 50px -12px #3c83f640;
            opacity: 0.92;
            color: #fff;
        }
    </style>
@endsection

@section('content')
    <section class="blog-section" dir="rtl">
        <div class="container">
            <div class="product-heading">
                <div>
                    <h2>הבלוג שלנו</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">בלוג</li>
                        </ol>
                    </nav>
                </div>
                <div class="product-search">
                    <input type="text" class="form-control form-control-lg" id="live-search"
                        placeholder="חיפוש בבלוג..." autocomplete="off" />
                    <i class="bi bi-search"></i>
                </div>
            </div>

            <div id="search-results"></div>

            <div id="static-results">
                <div class="row g-4">
                    @forelse ($blogs as $blog)
                        <div class="col-md-6 col-lg-4">
                            <div class="blog-card">
                                <img src="{{ asset($blog->image) }}" alt="{{ $blog->heading }}" class="blog-card-image">
                                <div class="blog-card-body">
                                    <div class="blog-card-meta">
                                        <span class="badge-meta">
                                            <i class="bi bi-clock"></i>
                                            {{ $blog->created_at->locale('he')->diffForHumans() }}
                                        </span>
                                    </div>
                                    <h3 class="blog-card-title">{{ Str::limit($blog->heading, 60) }}</h3>
                                    <p class="blog-card-excerpt">{!! Str::limit(strip_tags($blog->description), 120) !!}</p>
                                    <a href="{{ route('blogs.show_detail', $blog) }}" class="blog-read-btn" wire:navigate>
                                        קרא את המאמר
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted py-5">לא נמצאו פוסטים בבלוג</div>
                    @endforelse
                </div>

                @if ($blogs->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $blogs->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection

@section('script')
<script>
(function () {
    const input    = document.getElementById('live-search');
    const results  = document.getElementById('search-results');
    const staticEl = document.getElementById('static-results');
    const endpoint = '{{ route('blogs.search') }}';
    let timer;

    function renderCard(b) {
        return `<div class="col-md-6 col-lg-4">
            <div class="blog-card">
                <img src="${b.image}" alt="${b.heading}" class="blog-card-image">
                <div class="blog-card-body">
                    <div class="blog-card-meta">
                        <span class="badge-meta"><i class="bi bi-clock"></i> ${b.date}</span>
                    </div>
                    <h3 class="blog-card-title">${b.heading}</h3>
                    <p class="blog-card-excerpt">${b.description}</p>
            <a href="${b.url}" class="blog-read-btn" wire:navigate>קרא את המאמר</a>
                </div>
            </div>
        </div>`;
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);
        const q = this.value.trim();

        if (!q) {
            results.innerHTML = '';
            staticEl.style.display = '';
            return;
        }

        timer = setTimeout(function () {
            fetch(`${endpoint}?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    staticEl.style.display = 'none';
                    if (data.length === 0) {
                        results.innerHTML = '<p class="text-center text-muted py-4">לא נמצאו פוסטים</p>';
                    } else {
                        results.innerHTML = `<div class="row g-4">${data.map(renderCard).join('')}</div>`;
                    }
                });
        }, 300);
    });
})();
</script>
@endsection
