@extends('backend.master')

@section('title', 'Edit blog post')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">Blogs</a></li>
                    <li class="breadcrumb-item active">Edit Blog</li>
                </ol>
            </nav>
            <h2 class="h4">Edit blog post</h2>
        </div>

        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('blogs.index') }}" class="btn btn-sm btn-outline-gray-800 d-inline-flex align-items-center admin-back">
                <i class="bi bi-arrow-left me-2"></i>
                Blog posts
            </a>
        </div>
    </div>

    <div class="card card-body border-0 shadow">
        <form action="{{ route('blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Blog Image</label>

                @if ($blog->image)
                    <div class="mb-2">
                        <img src="{{ asset($blog->image) }}" width="120" class="rounded">
                    </div>
                @endif

                <input type="file" name="image" class="dropify @error('image') is-invalid @enderror"
                    data-max-file-size="10M" data-allowed-file-extensions="jpg png jpeg gif webp">

                @error('image')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Heading</label>
                <input type="text" name="heading" class="form-control @error('heading') is-invalid @enderror"
                    value="{{ old('heading', $blog->heading) }}">
                @error('heading')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control editor @error('description') is-invalid @enderror">{{ old('description', $blog->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Blogs Website</label>
                <input type="url" name="client_website"
                    class="form-control @error('client_website') is-invalid @enderror"
                    value="{{ old('client_website', $blog->client_website) }}">
                @error('client_website')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="author_id" class="form-label">Author</label>
                <select name="author_id" id="author_id" class="form-select @error('author_id') is-invalid @enderror">
                    <option value="">RSF (no named author)</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" @selected((string) old('author_id', $blog->author_id) === (string) $author->id)>{{ $author->name }}</option>
                    @endforeach
                </select>
                <small class="form-text text-muted">The name is shown once the author's page is published under Team.</small>
                @error('author_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @include('backend.blogs.publishing', ['blog' => $blog])

            @include('backend.includes.questions', [
                'items' => $blog->faq,
                'hint' => 'Optional. Shown at the end of the article.',
            ])

            @include('backend.includes.related-items', [
                'legend' => 'Related items below the article',
                'hint' => 'Links to other pages help visitors and search engines. When none are chosen, the next articles are shown.',
                'types' => ['product', 'blog', 'page'],
                'count' => \App\Models\Blog::RELATED_ITEMS_COUNT,
                'selected' => $blog->related_items,
            ])

            <div class="mb-3">
                <label class="form-label">Meta Title</label>
                <input type="text" name="meta_title" class="form-control @error('meta_title') is-invalid @enderror"
                    value="{{ old('meta_title', $blog->meta_title) }}">
                @error('meta_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Meta Keyword</label>
                <input type="text" name="meta_keyword" class="form-control @error('meta_keyword') is-invalid @enderror"
                    value="{{ old('meta_keyword', $blog->tags->pluck('name')->implode(', ')) }}">
                @error('meta_keyword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Meta Description</label>
                <textarea name="meta_description" rows="4" class="form-control @error('meta_description') is-invalid @enderror">{{ old('meta_description', $blog->meta_description) }}</textarea>
                @error('meta_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-sticky-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    Update Blog
                </button>
            </div>
        </form>
    </div>
@endsection
