@extends('frontend.master')

@section('title', 'נגישות')

@section('meta')
    <meta name="description" content="מידע על הנגשת השירותים שלנו – אנחנו מחויבים לנגישות מלאה לכלל המשתמשים.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="נגישות | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta property="og:description" content="מידע על הנגשת השירותים שלנו – אנחנו מחויבים לנגישות מלאה לכלל המשתמשים.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="נגישות | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="twitter:description" content="מידע על הנגשת השירותים שלנו – אנחנו מחויבים לנגישות מלאה לכלל המשתמשים.">
    <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
@endsection

@section('style')
<style>
    .accessibility-section {
        padding-block: 72px;
        background: var(--BG);
    }

    .accessibility-section .section-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 40px;
    }

    .accessibility-section h2 {
        color: var(--color-heading);
        font-size: var(--fs-h1);
        font-weight: 700;
        line-height: 1.1;
        margin: 0;
    }

    [data-bs-theme="dark"] .accessibility-section h2 {
        color: #90caf9;
    }

    .accessibility-card {
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #eee;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: box-shadow 0.25s, transform 0.25s;
    }

    [data-bs-theme="dark"] .accessibility-card {
        background: #161b22;
        border-color: #30363d;
    }

    .accessibility-card:hover {
        box-shadow: 0 8px 32px rgba(32, 95, 164, 0.14);
        transform: translateY(-4px);
    }

    .accessibility-card-image {
        width: 100%;
        aspect-ratio: 16/9;
        object-fit: cover;
    }

    .accessibility-card-image-placeholder {
        width: 100%;
        aspect-ratio: 16/9;
        background: url({{ asset('frontend/img/access1.png') }}) center/cover no-repeat;
    }

    .accessibility-card-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 12px;
    }

    .accessibility-card-title {
        color: var(--color-heading);
        font-size: var(--fs-card-title);
        font-weight: 700;
        line-height: 1.4;
        margin: 0;
    }

    [data-bs-theme="dark"] .accessibility-card-title {
        color: #90caf9;
    }

    .accessibility-card-excerpt {
        color: var(--color-muted);
        font-size: var(--fs-small);
        font-weight: 400;
        line-height: 1.6;
        margin: 0;
        flex: 1;
    }

    [data-bs-theme="dark"] .accessibility-card-excerpt {
        color: #8b949e;
    }

    .accessibility-card-link {
        margin-top: auto;
    }
</style>
@endsection

@section('content')
    <section class="accessibility-section" dir="rtl">
        <div class="container">
            <div class="section-top">
                <div>
                    <h2>נגישות</h2>
                    <nav aria-label="breadcrumb" class="mt-2">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">נגישות</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="row g-4">
                @forelse ($accessibilities as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="accessibility-card">
                            @if ($item->image)
                                <img src="{{ asset($item->image) }}" alt="{{ $item->heading }}" class="accessibility-card-image">
                            @else
                                <div class="accessibility-card-image-placeholder"></div>
                            @endif
                            <div class="accessibility-card-body">
                                <h3 class="accessibility-card-title">{{ $item->heading }}</h3>
                                @if ($item->description)
                                    <p class="accessibility-card-excerpt">
                                        {{ \App\View\Excerpt::fromHtml($item->description, 120) }}
                                    </p>
                                @endif
                                <a href="{{ route('accessibility.show_detail', $item) }}" class="button button-primary accessibility-card-link" wire:navigate>
                                    קרא עוד
                                    <i class="bi bi-arrow-left-short"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-5">לא נמצאו פריטי נגישות</div>
                @endforelse
            </div>

            @if ($accessibilities->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $accessibilities->links('frontend.pagination.bootstrap-five') }}
                </div>
            @endif
        </div>
    </section>
@endsection
