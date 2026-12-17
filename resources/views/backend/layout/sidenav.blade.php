<nav class="admin-mobile-bar d-flex d-lg-none align-items-center" aria-label="Admin top bar">
    <button type="button" class="admin-menu-button" data-admin-drawer-open aria-controls="sidebarMenu" aria-expanded="false" aria-label="Open menu">
        <i class="bi bi-list" aria-hidden="true"></i>
        @if ($sidebarUnreadMessages > 0)
            <span class="admin-menu-dot" title="Unread messages"></span>
        @endif
    </button>
    <a class="admin-mobile-brand" href="{{ route('dashboard') }}">
        @if (!empty($settings['site_logo']))
            <img src="{{ asset($settings['site_logo']) }}" height="32" alt="{{ $settings['site_name'] ?? 'RSF Israel' }}">
        @else
            <span class="text-truncate">{{ $settings['site_name'] ?? 'RSF Israel' }}</span>
        @endif
    </a>
    <a class="admin-bar-icon" href="{{ url('/') }}" target="_blank" rel="noopener" aria-label="View website" title="View website">
        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
    </a>
    <div class="dropdown">
        <button type="button" class="admin-bar-avatar" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
            @if (auth()->user()?->avatar)
                <img src="{{ \Illuminate\Support\Facades\Storage::url(auth()->user()->avatar) }}" alt="">
            @else
                <span aria-hidden="true">{{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}</span>
            @endif
        </button>
        <div class="dropdown-menu dropdown-menu-end admin-account-menu">
            <div class="admin-account-menu-head">
                <span class="d-block fw-semibold text-break">{{ auth()->user()?->name }}</span>
                <small class="d-block text-muted text-break">{{ auth()->user()?->email }}</small>
            </div>
            <a class="dropdown-item" href="{{ route('admin.profile.edit') }}"><i class="bi bi-person-circle" aria-hidden="true"></i> My profile</a>
            <a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear" aria-hidden="true"></i> Settings</a>
            <div class="dropdown-divider" role="separator"></div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item admin-account-signout"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sign out</button>
            </form>
        </div>
    </div>
</nav>

<div class="admin-drawer-backdrop d-lg-none" data-admin-drawer-close hidden></div>

<nav id="sidebarMenu" class="sidebar text-white" data-simplebar aria-label="Admin menu">
    <div class="sidebar-inner px-4 pt-3">
        <div class="sidebar-mobile-head d-flex d-lg-none align-items-center justify-content-between">
            <a class="admin-mobile-brand" href="{{ route('dashboard') }}">
                @if (!empty($settings['site_logo']))
                    <img src="{{ asset($settings['site_logo']) }}" height="32" alt="{{ $settings['site_name'] ?? 'RSF Israel' }}">
                @else
                    <span>{{ $settings['site_name'] ?? 'RSF Israel' }}</span>
                @endif
            </a>
            <button type="button" class="admin-drawer-close" data-admin-drawer-close aria-label="Close menu">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>
        <ul class="nav flex-column pt-3 pt-md-0">
            <li class="sidebar-brand d-none d-lg-block">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    @if (!empty($settings['site_logo']))
                        <img src="{{ asset($settings['site_logo']) }}" height="40" alt="{{ $settings['site_name'] ?? 'RSF Israel' }}">
                    @else
                        <span class="sidebar-brand-name">{{ $settings['site_name'] ?? 'RSF Israel' }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-speedometer2"></i></span>
                    <span class="sidebar-text">Dashboard</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('emails.*') ? 'active' : '' }}">
                <a href="{{ route('emails.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('emails.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-envelope"></i></span>
                    <span class="sidebar-text">Messages</span>
                    @if ($sidebarUnreadMessages > 0)
                        <span class="badge rounded-pill ms-auto" title="Unread messages">{{ $sidebarUnreadMessages }}</span>
                    @endif
                </a>
            </li>
            <li class="sidebar-group">Content</li>
            <li class="nav-item {{ request()->routeIs('homepage.*') ? 'active' : '' }}">
                <a href="{{ route('homepage.edit') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('homepage.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-house-door"></i></span>
                    <span class="sidebar-text">Homepage</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <a href="{{ route('products.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('products.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-box-seam"></i></span>
                    <span class="sidebar-text">Products</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('product-categories.*') ? 'active' : '' }}">
                <a href="{{ route('product-categories.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('product-categories.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-tags"></i></span>
                    <span class="sidebar-text">Product categories</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <a href="{{ route('projects.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('projects.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-kanban"></i></span>
                    <span class="sidebar-text">Projects</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('blogs.*') ? 'active' : '' }}">
                <a href="{{ route('blogs.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('blogs.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-journal-text"></i></span>
                    <span class="sidebar-text">Blog posts</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('pages.*') ? 'active' : '' }}">
                <a href="{{ route('pages.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('pages.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-file-earmark-text"></i></span>
                    <span class="sidebar-text">Pages</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('accessibilities.*') ? 'active' : '' }}">
                <a href="{{ route('accessibilities.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('accessibilities.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-universal-access"></i></span>
                    <span class="sidebar-text">Accessibility</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('team-members.*') ? 'active' : '' }}">
                <a href="{{ route('team-members.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('team-members.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-people"></i></span>
                    <span class="sidebar-text">Team</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                <a href="{{ route('clients.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('clients.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-building"></i></span>
                    <span class="sidebar-text">Client logos</span>
                </a>
            </li>
            <li class="sidebar-group">Site</li>
            <li class="nav-item {{ request()->routeIs('menus.*') ? 'active' : '' }}">
                <a href="{{ route('menus.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('menus.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-list-nested"></i></span>
                    <span class="sidebar-text">Menu builder</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <a href="{{ route('settings.index') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('settings.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-gear"></i></span>
                    <span class="sidebar-text">Settings</span>
                </a>
            </li>
            <li class="sidebar-group">Account</li>
            <li class="nav-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <a href="{{ route('admin.profile.edit') }}" class="nav-link d-flex align-items-center" @if (request()->routeIs('admin.profile.*')) aria-current="page" @endif>
                    <span class="sidebar-icon"><i class="bi bi-person-circle"></i></span>
                    <span class="sidebar-text">My profile</span>
                </a>
            </li>
            <li class="nav-item mt-4">
                <a href="{{ url('/') }}" class="nav-link sidebar-site-link d-flex align-items-center" target="_blank" rel="noopener">
                    <span class="sidebar-icon"><i class="bi bi-box-arrow-up-right"></i></span>
                    <span class="sidebar-text">View website</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-account d-flex d-lg-none align-items-center gap-3">
            @if (auth()->user()?->avatar)
                <img src="{{ \Illuminate\Support\Facades\Storage::url(auth()->user()->avatar) }}" class="sidebar-account-avatar" alt="">
            @else
                <span class="sidebar-account-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}</span>
            @endif
            <a href="{{ route('admin.profile.edit') }}" class="sidebar-account-text text-decoration-none">
                <span class="d-block text-truncate">{{ auth()->user()?->name }}</span>
                <small class="d-block text-truncate">{{ auth()->user()?->email }}</small>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="ms-auto">
                @csrf
                <button type="submit" class="sidebar-signout" aria-label="Sign out" title="Sign out">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

<script>
    (function () {
        var root = document.documentElement;
        var drawer = document.getElementById('sidebarMenu');
        var backdrop = document.querySelector('.admin-drawer-backdrop');
        var openButton = document.querySelector('[data-admin-drawer-open]');
        var closeButton = drawer.querySelector('.admin-drawer-close');
        var hideBackdropTimer;

        function open() {
            clearTimeout(hideBackdropTimer);
            backdrop.hidden = false;
            void backdrop.offsetWidth;
            root.classList.add('admin-drawer-open');
            openButton.setAttribute('aria-expanded', 'true');
            closeButton.focus();
        }

        function close() {
            if (!root.classList.contains('admin-drawer-open')) {
                return;
            }

            root.classList.remove('admin-drawer-open');
            openButton.setAttribute('aria-expanded', 'false');
            hideBackdropTimer = setTimeout(function () { backdrop.hidden = true; }, 300);
            openButton.focus();
        }

        openButton.addEventListener('click', open);
        document.querySelectorAll('[data-admin-drawer-close]').forEach(function (element) {
            element.addEventListener('click', close);
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                close();
            }
        });
        var bar = document.querySelector('.admin-mobile-bar');
        window.addEventListener('scroll', function () {
            bar.classList.toggle('is-scrolled', window.scrollY > 4);
        }, { passive: true });
        window.matchMedia('(min-width: 992px)').addEventListener('change', function (query) {
            if (query.matches) {
                close();
            }
        });
    })();
</script>
