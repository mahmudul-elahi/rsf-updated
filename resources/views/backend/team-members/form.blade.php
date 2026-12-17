@extends('backend.master')

@section('title', $member->exists ? 'Edit person' : 'Add person')

@php
    $links = array_values(old('links', $member->links ?? []));
    $links = array_pad($links, min(count($links) + 4, 50), []);
@endphp

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <h2 class="h4">{{ $member->exists ? 'Edit person' : 'Add person' }}</h2>
        <a href="{{ route('team-members.index') }}" class="btn btn-sm btn-outline-gray-800 d-inline-flex align-items-center admin-back">
            <i class="bi bi-arrow-left me-2"></i>
            Team
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-body border-0 shadow mb-4">
        <form action="{{ $member->exists ? route('team-members.update', $member) : route('team-members.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($member->exists)
                @method('PUT')
            @endif

            <div class="form-check mb-2">
                <input type="checkbox" class="form-check-input" name="is_published" value="1" id="is_published" @checked($errors->any() ? old('is_published') : $member->is_published)>
                <label class="form-check-label" for="is_published">Show on the site</label>
                <small class="form-text text-muted d-block">A role and an executive summary are required before a person can be shown.</small>
            </div>
            <div class="form-check mb-4">
                <input type="checkbox" class="form-check-input" name="has_profile" value="1" id="has_profile" @checked($errors->any() ? old('has_profile') : $member->has_profile)>
                <label class="form-check-label" for="has_profile">Has an author page and can write articles</label>
            </div>

            <div class="row">
                <div class="col-md-5 mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" dir="rtl" class="form-control" value="{{ old('name', $member->name) }}" required>
                </div>
                <div class="col-md-5 mb-3">
                    <label for="role" class="form-label">Role</label>
                    <input type="text" name="role" id="role" dir="rtl" class="form-control" value="{{ old('role', $member->role) }}">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="sort_order" class="form-label">Order</label>
                    <input type="number" min="0" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order', $member->sort_order) }}">
                </div>
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Photo</label>
                <input type="file" name="photo" id="photo" class="dropify" data-default-file="{{ $member->photo ? asset($member->photo) : '' }}" data-show-remove="false">
                <small class="form-text text-muted">A square photo works best, at least 400 × 400.</small>
            </div>

            <div class="mb-3">
                <label for="summary" class="form-label">Executive summary</label>
                <textarea name="summary" id="summary" rows="3" dir="rtl" class="form-control">{{ old('summary', $member->summary) }}</textarea>
                <small class="form-text text-muted">A short professional background. Shown on the About page and at the top of the author page.</small>
            </div>

            <h3 class="h5 mt-4 mb-3">Author page</h3>
            <div class="mb-3">
                <label for="background" class="form-label">Professional background</label>
                <textarea name="background" id="background" rows="6" class="form-control editor">{{ old('background', $member->background) }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="expertise" class="form-label">Areas of expertise</label>
                    <textarea name="expertise" id="expertise" rows="5" dir="rtl" class="form-control">{{ old('expertise', $member->expertise) }}</textarea>
                    <small class="form-text text-muted">One per line.</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="education" class="form-label">Education, training, and certifications</label>
                    <textarea name="education" id="education" rows="5" dir="rtl" class="form-control">{{ old('education', $member->education) }}</textarea>
                    <small class="form-text text-muted">One per line.</small>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $member->email) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $member->phone) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="linkedin_url" class="form-label">LinkedIn profile</label>
                    <input type="url" name="linkedin_url" id="linkedin_url" class="form-control" value="{{ old('linkedin_url', $member->linkedin_url) }}">
                </div>
            </div>

            <fieldset class="mb-3">
                <legend class="form-label fs-6">Projects, lectures, articles, interviews, podcasts, and other links</legend>
                @foreach ($links as $index => $link)
                    <div class="row g-2 mb-2">
                        <div class="col-md-3">
                            <select name="links[{{ $index }}][type]" class="form-select" aria-label="Link type">
                                @foreach (\App\Enums\ProfileLinkType::cases() as $type)
                                    <option value="{{ $type->value }}" @selected(($link['type'] ?? null) === $type->value)>{{ $type->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4"><input type="text" name="links[{{ $index }}][title]" dir="rtl" class="form-control" placeholder="Title" aria-label="Link title" value="{{ $link['title'] ?? '' }}"></div>
                        <div class="col-md-5"><input type="url" name="links[{{ $index }}][url]" class="form-control" placeholder="https://" aria-label="Link address" value="{{ $link['url'] ?? '' }}"></div>
                    </div>
                @endforeach
                <small class="form-text text-muted">Empty rows are ignored. Save to get more rows. Articles on this site are listed automatically.</small>
            </fieldset>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>
                Save
            </button>
        </form>
    </div>
@endsection
