<nav class="navbar xl:navbar-expand" id="navbar">
    <div class="container">
        <div class="d-flex align-items-center gap-5">
            <a class="navbar-brand" href="{{ route('home') }}" wire:navigate>
                @isset($settings['site_logo'])
                    <img src="{{ asset($settings['site_logo']) }}" {{ \App\View\ImageSize::attributes($settings['site_logo']) }} alt="{{ \App\View\SiteSettings::siteName() }} – דף הבית">
                @else
                    {{ \App\View\SiteSettings::siteName() }}
                @endisset
            </a>
            <button type="button" id="theme-toggle" class="btn btn-sm theme-toggle-btn" aria-label="החלף מצב תצוגה" title="החלף מצב תצוגה">
                <i class="fa-solid fa-moon theme-icon-dark" aria-hidden="true"></i>
                <i class="fa-solid fa-sun theme-icon-light" aria-hidden="true"></i>
            </button>
        </div>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer"
            data-bs-target="#site-menu" aria-controls="site-menu" aria-label="פתיחת תפריט הניווט">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
        <dialog class="drawer drawer-end" id="site-menu" aria-label="תפריט" data-lenis-prevent>
            <div class="drawer-header">
                <a class="drawer-logo" href="{{ route('home') }}" wire:navigate>
                    @isset($settings['site_logo'])
                        <img loading="lazy" src="{{ asset($settings['site_logo']) }}" {{ \App\View\ImageSize::attributes($settings['site_logo']) }} alt="{{ \App\View\SiteSettings::siteName() }} – דף הבית">
                    @else
                        {{ \App\View\SiteSettings::siteName() }}
                    @endisset
                </a>
                <button type="button" class="drawer-close" data-bs-dismiss="drawer" aria-label="סגירת התפריט"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
            </div>
            <div class="drawer-body" tabindex="-1" autofocus>
            <ul class="navbar-nav w-100">
                @forelse($menus as $menu)
                    @if ($menu->children->count() > 0)
                        <li class="nav-item has-menu">
                            <button class="nav-link {{ $menu->isCurrent(request()) ? 'active' : '' }}" type="button"
                                id="menu-toggle-{{ $menu->id }}" data-bs-toggle="menu" aria-expanded="false">
                                {{ $menu->name }}
                                <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                            </button>
                            <div class="menu" aria-labelledby="menu-toggle-{{ $menu->id }}">
                                @if ($menu->url !== '#')
                                    <a class="menu-item {{ $menu->isCurrent(request(), withChildren: false) ? 'active' : '' }}"
                                        href="{{ $menu->url }}" wire:navigate>{{ $menu->name }}</a>
                                @endif
                                @foreach ($menu->children as $child)
                                    <a class="menu-item {{ $child->isCurrent(request()) ? 'active' : '' }}"
                                        href="{{ $child->url }}"
                                        @if ($child->url !== '#' && !str_starts_with($child->url, '#') && !preg_match('#^/(admin|login|forgot-password|reset-password|verify-email|confirm-password|logout)(/|$)#', parse_url($child->url, PHP_URL_PATH) ?: '/')) wire:navigate @endif>
                                        {{ $child->name }}
                                    </a>
                                @endforeach
                            </div>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ $menu->isCurrent(request()) ? 'active' : '' }}"
                                href="{{ $menu->url }}"
                                @if ($menu->url !== '#' && !str_starts_with($menu->url, '#') && !preg_match('#^/(admin|login|forgot-password|reset-password|verify-email|confirm-password|logout)(/|$)#', parse_url($menu->url, PHP_URL_PATH) ?: '/')) wire:navigate @endif>
                                {{ $menu->name }}
                            </a>
                        </li>
                    @endif
                @empty
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}" wire:navigate>דף הבית</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.all') }}" wire:navigate>מוצרים</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('projects.all') }}" wire:navigate>פרויקטים</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('accessibility.index') }}" wire:navigate>נגישות</a>
                    </li>
                    @foreach ($pages as $page)
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pages.show_detail', $page) }}" wire:navigate>{{ $page->title }}</a>
                        </li>
                    @endforeach
                @endforelse

                <li class="nav-item nav-item-contact">
                    <a class="button button-primary" href="{{ route('contact.index') }}" wire:navigate><i class="bi bi-headset" aria-hidden="true"></i> צור קשר</a>
                </li>
            </ul>
            </div>
        </dialog>
    </div>
</nav>
