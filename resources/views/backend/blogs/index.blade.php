@extends('backend.master')

@section('title', 'Blog posts')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Blog posts</li>
                </ol>
            </nav>
            <h2 class="h4">Blog posts</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('blogs.create') }}" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center">
                <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                New post
            </a>
        </div>
    </div>

    <div class="card card-body border-0 shadow table-wrapper table-responsive">
        <table class="table table-hover hide-sm-col-1 hide-sm-col-4">
            <thead>
                <tr>
                    <th class="border-gray-200">#</th>
                    <th class="border-gray-200">Image</th>
                    <th class="border-gray-200">Heading</th>
                    <th class="border-gray-200">Status</th>
                    <th class="border-gray-200">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($blogs as $blog)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="avatar">
                                <img class="rounded" alt="" src="{{ asset($blog->image) }}">
                            </div>
                        </td>
                        <td>
                            <span class="fw-normal">{{ Str::limit($blog->heading, 70) }}</span>
                        </td>
                        <td>
                            @if ($blog->isPublished())
                                <span class="badge bg-success">Published {{ $blog->published_at->format('Y-m-d') }}</span>
                            @elseif ($blog->isScheduled())
                                <span class="badge bg-info">Scheduled for {{ $blog->published_at->format('Y-m-d') }}</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td>
                            <x-admin.row-actions :view="route('blogs.show_detail', $blog)" :view-label="$blog->isPublished() ? 'View on site' : 'Preview'" view-external
                                :edit="route('blogs.edit', $blog)"
                                :delete="route('blogs.destroy', $blog)" confirm="Delete this blog?" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No blogs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pt-4">
            {{ $blogs->links() }}
        </div>
    </div>
@endsection
