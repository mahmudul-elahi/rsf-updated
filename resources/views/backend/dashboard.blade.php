@extends('backend.master')

@section('title', 'Dashboard')

@section('content')

    <div class="py-4">
        <h4 class="mb-0">Overview</h4>
        <p class="text-muted small mb-0">Welcome back! Here's what's happening.</p>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-primary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px">
                        <i class="bi bi-box-seam fs-4 text-primary"></i>
                    </div>
                    <div>
                        <div class="h3 mb-0 fw-bold">{{ $totalProducts }}</div>
                        <div class="text-muted small">Products</div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <a href="{{ route('products.index') }}" class="text-primary small text-decoration-none">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-success bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px">
                        <i class="bi bi-kanban fs-4 text-success"></i>
                    </div>
                    <div>
                        <div class="h3 mb-0 fw-bold">{{ $totalProjects }}</div>
                        <div class="text-muted small">Projects</div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <a href="{{ route('projects.index') }}" class="text-success small text-decoration-none">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-warning bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px">
                        <i class="bi bi-journal-text fs-4 text-warning"></i>
                    </div>
                    <div>
                        <div class="h3 mb-0 fw-bold">{{ $totalBlogs }}</div>
                        <div class="text-muted small">Blog Posts</div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <a href="{{ route('blogs.index') }}" class="text-warning small text-decoration-none">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-info bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px">
                        <i class="bi bi-envelope fs-4 text-info"></i>
                    </div>
                    <div>
                        <div class="h3 mb-0 fw-bold">{{ $totalMessages }}</div>
                        <div class="text-muted small">
                            Messages
                            @if ($unreadMessages > 0)
                                <span class="badge bg-danger ms-1">{{ $unreadMessages }} new</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <a href="{{ route('emails.index') }}" class="text-info small text-decoration-none">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-secondary bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px">
                        <i class="bi bi-file-earmark-text fs-4 text-secondary"></i>
                    </div>
                    <div>
                        <div class="h3 mb-0 fw-bold">{{ $totalPages }}</div>
                        <div class="text-muted small">Pages</div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <a href="{{ route('pages.index') }}" class="text-secondary small text-decoration-none">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-purple bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px;background:rgba(147, 51, 234, 0.1)">
                        <i class="bi bi-universal-access fs-4" style="color:#9333ea"></i>
                    </div>
                    <div>
                        <div class="h3 mb-0 fw-bold">{{ $totalAccessibilities }}</div>
                        <div class="text-muted small">Accessibility</div>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <a href="{{ route('accessibilities.index') }}" class="small text-decoration-none" style="color:#9333ea">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box bg-danger bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width:52px;height:52px">
                        <i class="bi bi-people fs-4 text-danger"></i>
                    </div>
                    <div>
                        <div class="h3 mb-0 fw-bold">{{ $totalUsers }}</div>
                        <div class="text-muted small">Users</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Recent Messages</h6>
            <a href="{{ route('emails.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body p-0">
            @if ($recentMessages->isEmpty())
                <p class="text-muted text-center py-4 mb-0">No messages yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sender</th>
                                <th>Preview</th>
                                <th>Received</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentMessages as $message)
                                <tr>
                                    <td>
                                        <span class="fw-{{ $message->is_read ? 'normal' : 'bold' }}">
                                            {{ $message->full_name }}
                                        </span>
                                        @if (!$message->is_read)
                                            <span class="badge bg-danger ms-1">New</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ Str::limit($message->details, 80) }}</td>
                                    <td class="text-muted small text-nowrap">{{ $message->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('emails.show', $message) }}"
                                            class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

@endsection
