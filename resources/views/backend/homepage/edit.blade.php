@extends('backend.master')

@section('title', 'Homepage')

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
                    <li class="breadcrumb-item active" aria-current="page">Homepage</li>
                </ol>
            </nav>
            <h2 class="h4">Homepage</h2>
            <p class="mb-0">Texts shown on the homepage. Empty rows in a list are hidden; an empty text goes back to the default.</p>
        </div>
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
        <form action="{{ route('homepage.update') }}" method="POST">
            @csrf
            @method('PUT')

            <h3 class="h5 mt-4 mb-3">Banner</h3>
            <div class="mb-3">
                <label for="hero_title" class="form-label">Headline</label>
                <input type="text" name="hero_title" id="hero_title" dir="rtl" class="form-control" value="{{ old('hero_title', $content['hero_title']) }}">
            </div>
            <div class="mb-3">
                <label for="hero_subtitle" class="form-label">Subheadline</label>
                <textarea name="hero_subtitle" id="hero_subtitle" rows="3" dir="rtl" class="form-control">{{ old('hero_subtitle', $content['hero_subtitle']) }}</textarea>
            </div>
            <div class="mb-3">
                <label for="consultation_label" class="form-label">Consultation button</label>
                <input type="text" name="consultation_label" id="consultation_label" dir="rtl" class="form-control" value="{{ old('consultation_label', $content['consultation_label']) }}">
            </div>
            <div class="mb-3">
                <label for="solutions_label" class="form-label">Solutions button</label>
                <input type="text" name="solutions_label" id="solutions_label" dir="rtl" class="form-control" value="{{ old('solutions_label', $content['solutions_label']) }}">
            </div>

            <h3 class="h5 mt-4 mb-3">Statistics</h3>
            @for ($i = 0; $i < \App\View\HomepageContent::STATISTICS_COUNT; $i++)
                <div class="row g-2 mb-2">
                    <div class="col-md-4"><input type="text" name="statistics[{{ $i }}][value]" dir="rtl" class="form-control" aria-label="Statistic {{ $i + 1 }} Figure" placeholder="Figure" value="{{ old("statistics.$i.value", $content['statistics'][$i]['value'] ?? '') }}"></div>
                    <div class="col-md-8"><input type="text" name="statistics[{{ $i }}][label]" dir="rtl" class="form-control" aria-label="Statistic {{ $i + 1 }} Description" placeholder="Description" value="{{ old("statistics.$i.label", $content['statistics'][$i]['label'] ?? '') }}"></div>
                </div>
            @endfor

            <h3 class="h5 mt-4 mb-3">Clients and company summary</h3>
            <div class="mb-3">
                <label for="clients_title" class="form-label">Client logos title</label>
                <input type="text" name="clients_title" id="clients_title" dir="rtl" class="form-control" value="{{ old('clients_title', $content['clients_title']) }}">
                <small class="form-text text-muted">Logos are managed under Client Logos. The strip is hidden until a logo is added.</small>
            </div>
            <div class="mb-3">
                <label for="summary" class="form-label">Company summary</label>
                <textarea name="summary" id="summary" rows="3" dir="rtl" class="form-control">{{ old('summary', $content['summary']) }}</textarea>
                <small class="form-text text-muted">Uses the site description from Settings until you change it here.</small>
            </div>

            <h3 class="h5 mt-4 mb-3">Why work with us</h3>
            <div class="mb-3">
                <label for="advantages_title" class="form-label">Title</label>
                <input type="text" name="advantages_title" id="advantages_title" dir="rtl" class="form-control" value="{{ old('advantages_title', $content['advantages_title']) }}">
            </div>
            @for ($i = 0; $i < \App\View\HomepageContent::ADVANTAGES_COUNT; $i++)
                <div class="row g-2 mb-2">
                    <div class="col-md-4"><input type="text" name="advantages[{{ $i }}][title]" dir="rtl" class="form-control" aria-label="Advantage {{ $i + 1 }} Title" placeholder="Title" value="{{ old("advantages.$i.title", $content['advantages'][$i]['title'] ?? '') }}"></div>
                    <div class="col-md-8"><textarea name="advantages[{{ $i }}][text]" dir="rtl" class="form-control" aria-label="Advantage {{ $i + 1 }} Text" placeholder="Text" rows="2">{{ old("advantages.$i.text", $content['advantages'][$i]['text'] ?? '') }}</textarea></div>
                </div>
            @endfor

            <h3 class="h5 mt-4 mb-3">Questions and answers</h3>
            <div class="mb-3">
                <label for="faq_title" class="form-label">Title</label>
                <input type="text" name="faq_title" id="faq_title" dir="rtl" class="form-control" value="{{ old('faq_title', $content['faq_title']) }}">
            </div>
            @for ($i = 0; $i < \App\View\HomepageContent::FAQ_COUNT; $i++)
                <div class="row g-2 mb-2">
                    <div class="col-md-4"><input type="text" name="faq[{{ $i }}][question]" dir="rtl" class="form-control" aria-label="FAQ {{ $i + 1 }} Question" placeholder="Question" value="{{ old("faq.$i.question", $content['faq'][$i]['question'] ?? '') }}"></div>
                    <div class="col-md-8"><textarea name="faq[{{ $i }}][answer]" dir="rtl" class="form-control" aria-label="FAQ {{ $i + 1 }} Answer" placeholder="Answer" rows="2">{{ old("faq.$i.answer", $content['faq'][$i]['answer'] ?? '') }}</textarea></div>
                </div>
            @endfor

            <h3 class="h5 mt-4 mb-3">Contact form</h3>
            <div class="mb-3">
                <label for="contact_title" class="form-label">Title</label>
                <input type="text" name="contact_title" id="contact_title" dir="rtl" class="form-control" value="{{ old('contact_title', $content['contact_title']) }}">
            </div>
            <div class="mb-3">
                <label for="contact_intro" class="form-label">Introduction</label>
                <textarea name="contact_intro" id="contact_intro" rows="3" dir="rtl" class="form-control">{{ old('contact_intro', $content['contact_intro']) }}</textarea>
            </div>
            <div class="mb-3">
                <label for="contact_submit" class="form-label">Submit button</label>
                <input type="text" name="contact_submit" id="contact_submit" dir="rtl" class="form-control" value="{{ old('contact_submit', $content['contact_submit']) }}">
            </div>
            <fieldset class="mb-3">
                <legend class="form-label fs-6">Fields to show</legend>
                @foreach (['company_name' => 'Company', 'phone' => 'Phone', 'details' => 'Message'] as $field => $label)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="contact_fields[]" value="{{ $field }}" id="contact_field_{{ $field }}"
                            @checked(in_array($field, $errors->any() ? old('contact_fields', []) : $content['contact_fields'], true))>
                        <label class="form-check-label" for="contact_field_{{ $field }}">{{ $label }}</label>
                    </div>
                @endforeach
                <small class="form-text text-muted">Name and email are always shown. This applies to the contact form on every page.</small>
            </fieldset>

            <div class="admin-sticky-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    Update Homepage
                </button>
            </div>
        </form>
    </div>
@endsection
