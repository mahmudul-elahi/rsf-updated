<nav class="navbar navbar-expand-xl" id="navbar">
    <div class="container">
        <div class="d-flex align-items-center gap-3">
            <a class="navbar-brand" href="{{ route('home') }}" wire:navigate>
                @isset($settings['site_logo'])
                    <img src="{{ asset($settings['site_logo']) }}" alt="לוגו">
                @else
                    {{ $settings['site_name'] ?? 'RSF' }}
                @endisset
            </a>
            <button id="theme-toggle" class="btn btn-sm theme-toggle-btn" aria-label="החלף מצב תצוגה" title="החלף מצב תצוגה">
                <i class="fa-solid fa-moon theme-icon-dark"></i>
                <i class="fa-solid fa-sun theme-icon-light d-none"></i>
            </button>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false"
            aria-label="תפריט ניווט">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavId">
            <ul class="navbar-nav w-100">
                @forelse($menus as $menu)
                    @if ($menu->children->count() > 0)
                        <li class="nav-item dropdown">
                            @if ($menu->url !== '#')
                                <a class="nav-link {{ request()->url() == $menu->url ? 'active' : '' }}"
                                    href="{{ $menu->url }}" wire:navigate>{{ $menu->name }}</a>
                                <button type="button" class="nav-submenu-toggle" id="dropdown{{ $menu->id }}"
                                    data-bs-toggle="dropdown" aria-expanded="false"
                                    aria-label="פתיחת תפריט {{ $menu->name }}">
                                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            @else
                                <a class="nav-link dropdown-toggle" href="#" id="dropdown{{ $menu->id }}" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ $menu->name }}
                                    <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                                </a>
                            @endif
                            <ul class="dropdown-menu" aria-labelledby="dropdown{{ $menu->id }}">
                                @foreach ($menu->children as $child)
                                    <li>
                                        <a class="dropdown-item {{ request()->url() == $child->url ? 'active' : '' }}"
                                            href="{{ $child->url }}"
                                            @if ($child->url !== '#' && !str_starts_with($child->url, '#') && !preg_match('#^/(admin|login|forgot-password|reset-password|verify-email|confirm-password|logout)(/|$)#', parse_url($child->url, PHP_URL_PATH) ?: '/')) wire:navigate @endif>
                                            {{ $child->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->url() == $menu->url ? 'active' : '' }}"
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
                    <a class="button button-primary" href="{{ route('contact.index') }}" wire:navigate>צור קשר</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
