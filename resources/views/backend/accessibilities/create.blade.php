@extends('backend.master')

@section('title', 'New accessibility item')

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
                    <li class="breadcrumb-item"><a href="{{ route('accessibilities.index') }}">Accessibility</a></li>
                    <li class="breadcrumb-item active" aria-current="page">New</li>
                </ol>
            </nav>
            <h2 class="h4">New accessibility item</h2>
        </div>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="{{ route('accessibilities.index') }}" class="btn btn-sm btn-outline-gray-800 d-inline-flex align-items-center admin-back">
                <i class="bi bi-arrow-left me-2"></i>
                Accessibility
            </a>
        </div>
    </div>

    <div class="card card-body border-0 shadow">
        <form action="{{ route('accessibilities.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="image" class="form-label">Accessibility Image</label>
                <input type="file" name="image" id="image" class="dropify @error('image') is-invalid @enderror"
                    data-max-file-size="10M" data-allowed-file-extensions="jpg png jpeg gif webp">
                @error('image')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="heading" class="form-label">Heading</label>
                <input type="text" name="heading" id="heading"
                    class="form-control @error('heading') is-invalid @enderror" value="{{ old('heading') }}">
                @error('heading')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" rows="4"
                    class="form-control editor @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="meta_title" class="form-label">Meta Title</label>
                <input type="text" name="meta_title" id="meta_title"
                    class="form-control @error('meta_title') is-invalid @enderror" value="{{ old('meta_title') }}">
                @error('meta_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="meta_keyword" class="form-label">Meta Keyword</label>
                <input name="meta_keyword" id="meta_keyword"
                    class="form-control @error('meta_keyword') is-invalid @enderror" value="{{ old('meta_keyword') }}">
                @error('meta_keyword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="meta_description" class="form-label">Meta Description</label>
                <textarea name="meta_description" id="meta_description" rows="4"
                    class="form-control @error('meta_description') is-invalid @enderror">{{ old('meta_description') }}</textarea>
                @error('meta_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-sticky-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Create Item
                </button>
            </div>
        </form>
    </div>
@endsection
