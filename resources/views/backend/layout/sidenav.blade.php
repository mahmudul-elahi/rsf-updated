<nav class="navbar navbar-dark navbar-theme-primary px-4 col-12 d-lg-none">
    <a class="navbar-brand me-lg-5" href="{{ route('dashboard') }}">
        @if (!empty($settings['site_logo']))
            <img class="navbar-brand-dark" src="{{ asset($settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Logo' }}" />
            <img class="navbar-brand-light" src="{{ asset($settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Logo' }}" />
        @else
            <span class="text-white fw-bold">{{ $settings['site_name'] ?? 'RSF Israel' }}</span>
        @endif
    </a>
    <div class="d-flex align-items-center">
        <button class="navbar-toggler d-lg-none collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>

<nav id="sidebarMenu" class="sidebar d-lg-block bg-gray-800 text-white collapse" data-simplebar>
    <div class="sidebar-inner px-4 pt-3">
        <div
            class="user-card d-flex d-md-none align-items-center justify-content-between justify-content-md-center pb-4">
            <div class="d-flex align-items-center">
                <div class="avatar-lg me-4">
                    @if (auth()->user()?->avatar)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url(auth()->user()->avatar) }}" class="card-img-top rounded-circle border-white"
                            alt="{{ auth()->user()->name }}">
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                            style="width:52px;height:52px;background:#6366f1;font-size:18px">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                </div>
                <div class="d-block">
                    <h2 class="h5 mb-3">Hi, {{ auth()->user()?->name ?? 'Admin' }}</h2>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm d-inline-flex align-items-center">
                            <svg class="icon icon-xxs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
            <div class="collapse-close d-md-none">
                <a href="#sidebarMenu" data-bs-toggle="collapse" data-bs-target="#sidebarMenu"
                    aria-controls="sidebarMenu" aria-expanded="true" aria-label="Toggle navigation">
                    <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </a>
            </div>
        </div>
        <ul class="nav flex-column pt-3 pt-md-0">
            <li class="sidebar-brand">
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
    </div>
</nav>
