@extends('backend.master')

@section('title', 'Edit page')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{ route('pages.index') }}">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
            <h2 class="h4">Edit page</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('pages.index') }}" class="btn btn-sm btn-outline-gray-800 d-inline-flex align-items-center admin-back">
                <i class="bi bi-arrow-left me-2"></i>
                Pages
            </a>
        </div>
    </div>

    <div class="card card-body border-0 shadow">
        <form action="{{ route('pages.update', $page) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $page->title) }}">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea name="content" id="content" rows="8" class="form-control editor @error('content') is-invalid @enderror">{{ old('content', $page->content) }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @include('backend.pages.fields', ['page' => $page])

            @include('backend.includes.questions', [
                'items' => $page->faq,
                'hint' => 'Optional. Shown below the text. On a “Questions and answers” page, questions with the same topic are shown together, in the order of the rows.',
                'extendable' => true,
            ])

            <div class="mb-3">
                <label for="meta_title" class="form-label">Meta Title</label>
                <input type="text" name="meta_title" id="meta_title"
                    class="form-control @error('meta_title') is-invalid @enderror"
                    value="{{ old('meta_title', $page->meta_title) }}">
                @error('meta_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="meta_keyword" class="form-label">Focus Keyword</label>
                <input type="text" name="meta_keyword" id="meta_keyword"
                    class="form-control @error('meta_keyword') is-invalid @enderror"
                    value="{{ old('meta_keyword', $page->tags->pluck('name')->implode(', ')) }}">
                <small class="form-text text-muted">The search phrase this page should be found for. Separate several with commas.</small>
                @error('meta_keyword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="meta_description" class="form-label">Meta Description</label>
                <textarea name="meta_description" id="meta_description" rows="4"
                    class="form-control @error('meta_description') is-invalid @enderror">{{ old('meta_description', $page->meta_description) }}</textarea>
                @error('meta_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Social Image</label>
                <input type="file" name="image" id="image" class="dropify @error('image') is-invalid @enderror" data-default-file="{{ $page->image ? asset($page->image) : '' }}">
                <small class="form-text text-muted">Shown when the page is shared. Recommended size: 1200 × 630. The default image from Settings is used when empty.</small>
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="schema_type" class="form-label">Page Type (structured data)</label>
                <select name="schema_type" id="schema_type" class="form-select @error('schema_type') is-invalid @enderror">
                    @foreach (\App\Enums\PageSchemaType::cases() as $type)
                        <option value="{{ $type->value }}" @selected(old('schema_type', $page->schema_type->value) === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
                <small class="form-text text-muted">Choose “Questions and answers” for a page that is only about questions. They are divided by topic there.</small>
                @error('schema_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-sticky-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    Update Page
                </button>
            </div>
        </form>
    </div>
@endsection
