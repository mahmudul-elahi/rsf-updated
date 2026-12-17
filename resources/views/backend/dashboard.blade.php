@extends('backend.master')

@section('title', 'Dashboard')

@section('content')

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 py-4">
        <div>
            <h4 class="mb-0">Welcome back, {{ Str::before(auth()->user()->name, ' ') }}</h4>
            <p class="text-muted small mb-0">
                @if ($unreadMessages > 0)
                    You have <a href="{{ route('emails.index') }}" class="fw-bold">{{ $unreadMessages }} unread {{ Str::plural('message', $unreadMessages) }}</a>.
                @else
                    You're all caught up — no unread messages.
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('products.create') }}" class="btn btn-sm btn-gray-800"><i class="bi bi-plus-lg me-1"></i> Product</a>
            <a href="{{ route('blogs.create') }}" class="btn btn-sm btn-outline-gray-800"><i class="bi bi-plus-lg me-1"></i> Blog Post</a>
            <a href="{{ route('projects.create') }}" class="btn btn-sm btn-outline-gray-800"><i class="bi bi-plus-lg me-1"></i> Project</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100 admin-stat-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="admin-stat-icon admin-stat-{{ $stat['color'] }}">
                            <i class="bi {{ $stat['icon'] }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="h3 mb-0 fw-bold">{{ $stat['count'] }}</div>
                            <a href="{{ route($stat['route']) }}" class="stretched-link text-muted small text-decoration-none">
                                {{ $stat['label'] }}
                            </a>
                            @if ($stat['route'] === 'emails.index' && $unreadMessages > 0)
                                <span class="badge bg-danger ms-1">{{ $unreadMessages }} new</span>
                            @endif
                        </div>
                        <i class="bi bi-chevron-right text-gray-400"></i>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 admin-stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="admin-stat-icon admin-stat-dark">
                        <i class="bi bi-house-door"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold">Edit Homepage</div>
                        <a href="{{ route('homepage.edit') }}" class="stretched-link text-muted small text-decoration-none">Texts, images &amp; FAQ</a>
                    </div>
                    <i class="bi bi-chevron-right text-gray-400"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Recent Messages</h6>
            <a href="{{ route('emails.index') }}" class="btn btn-sm btn-outline-gray-800">View All</a>
        </div>
        <div class="card-body p-0">
            @if ($recentMessages->isEmpty())
                <div class="text-muted text-center py-5">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                    No messages yet.
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach ($recentMessages as $message)
                        <a href="{{ route('emails.show', $message) }}"
                            class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3">
                            <span @class(['admin-unread-dot', 'invisible' => $message->is_read]) title="Unread"></span>
                            <span class="text-truncate" style="width: 200px">
                                <span @class(['fw-bold' => ! $message->is_read])>{{ $message->full_name }}</span>
                            </span>
                            <span class="text-muted small text-truncate flex-grow-1 d-none d-md-block">{{ Str::limit($message->details, 100) }}</span>
                            <span class="text-muted small text-nowrap ms-auto">{{ $message->created_at->diffForHumans() }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@endsection
