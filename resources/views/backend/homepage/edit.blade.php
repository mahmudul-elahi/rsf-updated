@extends('backend.master')

@section('title', 'Homepage')

@php
    $sections = [
        'banner' => 'Banner',
        'statistics' => 'Statistics',
        'clients' => 'Clients',
        'advantages' => 'Why us',
        'faq' => 'Questions',
        'contact' => 'Contact form',
    ];
    $listValue = fn (string $list, int $index, string $field): string => (string) old("$list.$index.$field", $content[$list][$index][$field] ?? '');
    $filled = fn (string $list, int $count, array $fields): int => collect(range(0, $count - 1))
        ->filter(fn (int $index): bool => collect($fields)->contains(fn (string $field): bool => trim($listValue($list, $index, $field)) !== ''))
        ->count();
    /** The rows a growable list shows: what was just sent back with an error, else what is saved, else one empty row to fill in. */
    $listRows = fn (string $list): array => (array) (old($list) ?? $content[$list]) ?: [[]];
    $shownCount = fn (array $rows): int => collect($rows)->filter(fn (mixed $row): bool => trim(implode('', array_map('strval', (array) $row))) !== '')->count();
    $advantageRows = $listRows('advantages');
    $faqRows = $listRows('faq');
@endphp

@section('style')
    <style>
        .hp-editor {
            max-width: 920px;
        }

        .hp-jump {
            position: sticky;
            top: 0;
            z-index: 6;
            display: flex;
            gap: 0.5rem;
            margin: 0 -0.25rem 1.25rem;
            padding: 0.625rem 0.25rem;
            overflow-x: auto;
            background: rgba(243, 246, 249, 0.92);
            backdrop-filter: blur(8px);
            scrollbar-width: none;
        }

        .hp-jump::-webkit-scrollbar {
            display: none;
        }

        .hp-jump a {
            flex-shrink: 0;
            padding: 0.4rem 0.875rem;
            border: 1px solid #dbe3ec;
            border-radius: 999px;
            background: #fff;
            color: #334155;
            font-size: 0.8125rem;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }

        .hp-jump a:hover,
        .hp-jump a.is-current {
            border-color: var(--admin-ink, #0e2a47);
            background: var(--admin-ink, #0e2a47);
            color: #fff;
        }

        .hp-section {
            margin-bottom: 1.25rem;
            border: 0;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 1px 2px rgba(14, 42, 71, 0.06), 0 6px 20px rgba(14, 42, 71, 0.05);
            scroll-margin-top: 4.5rem;
        }

        .hp-section-head {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            gap: 0.25rem 1rem;
            padding: 1.125rem 1.5rem;
            border-bottom: 1px solid #e8eef4;
        }

        .hp-section-head h3 {
            margin: 0;
            font-size: 1.0625rem;
            font-weight: 600;
        }

        .hp-section-head p {
            flex-basis: 100%;
            order: 3;
            margin: 0;
            color: #64748b;
            font-size: 0.8125rem;
        }

        .hp-count {
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 500;
            white-space: nowrap;
        }

        .hp-section-body {
            padding: 1.25rem 1.5rem 1.5rem;
        }

        .hp-item {
            position: relative;
            padding: 1rem 1rem 1rem 3.25rem;
            border: 1px solid #e8eef4;
            border-radius: 0.75rem;
            background: #fafcfd;
        }

        .hp-item + .hp-item {
            margin-top: 0.75rem;
        }

        .hp-item-number {
            position: absolute;
            top: 1rem;
            left: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.625rem;
            height: 1.625rem;
            border-radius: 50%;
            background: #e5effa;
            color: #164778;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .hp-item.is-empty .hp-item-number {
            background: #eef1f4;
            color: #94a3b8;
        }

        .hp-item:has(> .hp-item-remove) {
            padding-right: 3rem;
        }

        .hp-item-remove {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.75rem;
            height: 1.75rem;
            padding: 0;
            border: 1px solid transparent;
            border-radius: 50%;
            background: transparent;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        .hp-item-remove:hover,
        .hp-item-remove:focus-visible {
            border-color: #fecaca;
            background: #fef2f2;
            color: #dc2626;
        }

        .hp-add {
            margin-top: 0.75rem;
        }

        .hp-item .form-label {
            margin-bottom: 0.25rem;
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .hp-switches {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem 1.75rem;
        }

        .hp-savebar {
            position: sticky;
            bottom: 0;
            z-index: 6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin: 0 0 1.5rem;
            padding: 0.875rem 1.25rem;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 -2px 18px rgba(14, 42, 71, 0.1);
            backdrop-filter: blur(8px);
        }

        @media (max-width: 991.98px) {
            .hp-jump {
                top: 60px;
            }

            .hp-section {
                scroll-margin-top: 8rem;
            }
        }

        @media (max-width: 575.98px) {
            .hp-section-head,
            .hp-section-body {
                padding-inline: 1rem;
            }

            .hp-item {
                padding: 0.875rem 0.875rem 0.875rem 2.875rem;
            }

            .hp-item-number {
                top: 0.875rem;
                left: 0.75rem;
            }

            .hp-savebar {
                margin-inline: -1rem;
                padding: 0.75rem 1rem;
                border-radius: 0;
            }

            .hp-savebar .btn {
                flex: 1;
            }
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center py-4">
        <div>
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" aria-label="Dashboard"><i class="bi bi-house-door"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Homepage</li>
                </ol>
            </nav>
            <h2 class="h4">Homepage</h2>
            <p class="mb-0">The texts on the website’s homepage. An empty text goes back to the default.</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-gray-800 d-inline-flex align-items-center">
            <i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i>View
        </a>
    </div>

    <form action="{{ route('homepage.update') }}" method="POST" enctype="multipart/form-data" class="hp-editor">
        @csrf
        @method('PUT')

        <nav class="hp-jump" aria-label="Homepage sections">
            @foreach ($sections as $id => $label)
                <a href="#hp-{{ $id }}">{{ $label }}</a>
            @endforeach
        </nav>

        <section class="hp-section" id="hp-banner" aria-labelledby="hp-banner-title">
            <div class="hp-section-head">
                <h3 id="hp-banner-title">Banner</h3>
                <p>The big title, buttons and photo at the top of the homepage.</p>
            </div>
            <div class="hp-section-body">
                <div class="mb-3">
                    <label for="hero_title" class="form-label">Headline</label>
                    <input type="text" name="hero_title" id="hero_title" dir="rtl" class="form-control @error('hero_title') is-invalid @enderror" value="{{ old('hero_title', $content['hero_title']) }}">
                </div>
                <div class="mb-3">
                    <label for="hero_subtitle" class="form-label">Subheadline</label>
                    <textarea name="hero_subtitle" id="hero_subtitle" rows="3" dir="rtl" class="form-control @error('hero_subtitle') is-invalid @enderror">{{ old('hero_subtitle', $content['hero_subtitle']) }}</textarea>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label for="consultation_label" class="form-label">Consultation button</label>
                        <input type="text" name="consultation_label" id="consultation_label" dir="rtl" class="form-control" value="{{ old('consultation_label', $content['consultation_label']) }}">
                    </div>
                    <div class="col-sm-6">
                        <label for="solutions_label" class="form-label">Solutions button</label>
                        <input type="text" name="solutions_label" id="solutions_label" dir="rtl" class="form-control" value="{{ old('solutions_label', $content['solutions_label']) }}">
                    </div>
                </div>
                <div class="mt-3">
                    <label for="hero_image" class="form-label">Background image</label>
                    <input type="file" name="hero_image" id="hero_image" class="dropify" accept="image/jpeg,image/png,image/webp"
                        data-allowed-file-extensions="jpg jpeg png webp" data-max-file-size="10M" data-default-file="{{ asset($heroImage) }}">
                    @error('hero_image')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">A wide landscape photo, at least 1920 pixels across. It is darkened behind the text so the text stays readable.</small>
                    @if ($hasOwnHeroImage)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_hero_image" value="1" id="remove_hero_image">
                            <label class="form-check-label" for="remove_hero_image">Go back to the original photo</label>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="hp-section" id="hp-statistics" aria-labelledby="hp-statistics-title" data-hp-list>
            <div class="hp-section-head">
                <h3 id="hp-statistics-title">Statistics</h3>
                <span class="hp-count" data-hp-count>{{ $filled('statistics', \App\View\HomepageContent::STATISTICS_COUNT, ['value', 'label']) }} of {{ \App\View\HomepageContent::STATISTICS_COUNT }} shown</span>
                <p>The strip of figures under the banner. Leave a row empty to hide it.</p>
            </div>
            <div class="hp-section-body">
                @for ($i = 0; $i < \App\View\HomepageContent::STATISTICS_COUNT; $i++)
                    <div class="hp-item" data-hp-item>
                        <span class="hp-item-number" aria-hidden="true">{{ $i + 1 }}</span>
                        <div class="row g-2">
                            <div class="col-4 col-md-3">
                                <label class="form-label" for="statistic-{{ $i }}-value">Figure</label>
                                <input type="text" name="statistics[{{ $i }}][value]" id="statistic-{{ $i }}-value" dir="rtl" class="form-control @error("statistics.$i.value") is-invalid @enderror" placeholder="+30" value="{{ $listValue('statistics', $i, 'value') }}">
                            </div>
                            <div class="col-8 col-md-9">
                                <label class="form-label" for="statistic-{{ $i }}-label">Description</label>
                                <input type="text" name="statistics[{{ $i }}][label]" id="statistic-{{ $i }}-label" dir="rtl" class="form-control @error("statistics.$i.label") is-invalid @enderror" value="{{ $listValue('statistics', $i, 'label') }}">
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </section>

        <section class="hp-section" id="hp-clients" aria-labelledby="hp-clients-title">
            <div class="hp-section-head">
                <h3 id="hp-clients-title">Clients and company summary</h3>
                <p>The client logo strip and the short text about the company.</p>
            </div>
            <div class="hp-section-body">
                <div class="mb-3">
                    <label for="clients_title" class="form-label">Client logos title</label>
                    <input type="text" name="clients_title" id="clients_title" dir="rtl" class="form-control" value="{{ old('clients_title', $content['clients_title']) }}">
                    <small class="form-text text-muted">Logos are managed in <a href="{{ route('clients.index') }}">Client logos</a>. The strip is hidden until logos are added and turned on there.</small>
                </div>
                <div>
                    <label for="summary" class="form-label">Company summary</label>
                    <textarea name="summary" id="summary" rows="4" dir="rtl" class="form-control">{{ old('summary', $content['summary']) }}</textarea>
                    <small class="form-text text-muted">Uses the site description from <a href="{{ route('settings.index') }}">Settings</a> until you change it here.</small>
                </div>
            </div>
        </section>

        <section class="hp-section" id="hp-advantages" aria-labelledby="hp-advantages-title" data-hp-list data-hp-max="{{ \App\View\HomepageContent::ADVANTAGES_MAX }}">
            <div class="hp-section-head">
                <h3 id="hp-advantages-title">Why work with us</h3>
                <span class="hp-count" data-hp-count>{{ $shownCount($advantageRows) }} shown</span>
                <p>The reasons to choose RSF, each with a short explanation. Add as many as you like.</p>
            </div>
            <div class="hp-section-body">
                <div class="mb-3">
                    <label for="advantages_title" class="form-label">Section title</label>
                    <input type="text" name="advantages_title" id="advantages_title" dir="rtl" class="form-control" value="{{ old('advantages_title', $content['advantages_title']) }}">
                </div>
                <div data-hp-items>
                    @foreach ($advantageRows as $index => $row)
                        @include('backend.homepage.advantage-item', ['index' => $index, 'row' => $row, 'number' => $loop->iteration])
                    @endforeach
                </div>
                <template data-hp-template>
                    @include('backend.homepage.advantage-item', ['index' => '__INDEX__', 'row' => [], 'number' => ''])
                </template>
                <button type="button" class="btn btn-sm btn-outline-primary hp-add" data-hp-add><i class="bi bi-plus-lg" aria-hidden="true"></i> Add a reason</button>
            </div>
        </section>

        <section class="hp-section" id="hp-faq" aria-labelledby="hp-faq-title" data-hp-list data-hp-max="{{ \App\View\HomepageContent::FAQ_MAX }}">
            <div class="hp-section-head">
                <h3 id="hp-faq-title">Questions and answers</h3>
                <span class="hp-count" data-hp-count>{{ $shownCount($faqRows) }} shown</span>
                <p>The questions near the bottom of the homepage. A question needs an answer. Add as many as you like.</p>
            </div>
            <div class="hp-section-body">
                <div class="mb-3">
                    <label for="faq_title" class="form-label">Section title</label>
                    <input type="text" name="faq_title" id="faq_title" dir="rtl" class="form-control" value="{{ old('faq_title', $content['faq_title']) }}">
                </div>
                <div data-hp-items>
                    @foreach ($faqRows as $index => $row)
                        @include('backend.homepage.faq-item', ['index' => $index, 'row' => $row, 'number' => $loop->iteration])
                    @endforeach
                </div>
                <template data-hp-template>
                    @include('backend.homepage.faq-item', ['index' => '__INDEX__', 'row' => [], 'number' => ''])
                </template>
                <button type="button" class="btn btn-sm btn-outline-primary hp-add" data-hp-add><i class="bi bi-plus-lg" aria-hidden="true"></i> Add a question</button>
            </div>
        </section>

        <section class="hp-section" id="hp-contact" aria-labelledby="hp-contact-title">
            <div class="hp-section-head">
                <h3 id="hp-contact-title">Contact form</h3>
                <p>The form at the end of the homepage. The fields you pick apply to the contact form on every page.</p>
            </div>
            <div class="hp-section-body">
                <div class="mb-3">
                    <label for="contact_title" class="form-label">Title</label>
                    <input type="text" name="contact_title" id="contact_title" dir="rtl" class="form-control" value="{{ old('contact_title', $content['contact_title']) }}">
                </div>
                <div class="mb-3">
                    <label for="contact_intro" class="form-label">Introduction</label>
                    <textarea name="contact_intro" id="contact_intro" rows="3" dir="rtl" class="form-control">{{ old('contact_intro', $content['contact_intro']) }}</textarea>
                </div>
                <div class="mb-4">
                    <label for="contact_submit" class="form-label">Send button</label>
                    <input type="text" name="contact_submit" id="contact_submit" dir="rtl" class="form-control" value="{{ old('contact_submit', $content['contact_submit']) }}">
                </div>
                <fieldset>
                    <legend class="form-label fs-6">Fields to show</legend>
                    <div class="hp-switches">
                        @foreach (['phone' => 'Phone', 'company_name' => 'Site name', 'email' => 'Email', 'details' => 'Message'] as $field => $label)
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" role="switch" name="contact_fields[]" value="{{ $field }}" id="contact_field_{{ $field }}"
                                    @checked(in_array($field, $errors->any() ? old('contact_fields', []) : $content['contact_fields'], true))>
                                <label class="form-check-label" for="contact_field_{{ $field }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('contact_fields')
                        <div class="text-danger small mt-2" role="alert">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted d-block mt-2">The name is always shown. Keep the phone or the email on, so you can reply.</small>
                </fieldset>
            </div>
        </section>

        <div class="hp-savebar">
            <span class="small text-muted d-none d-sm-inline">Changes show on the homepage once you save.</span>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center justify-content-center">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Save homepage
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            /** Text boxes grow with their text, so nothing is hidden behind a scrollbar. */
            function fitTextareas(container) {
                container.querySelectorAll('textarea').forEach(function (textarea) {
                    function fit() {
                        textarea.style.height = 'auto';
                        textarea.style.height = (textarea.scrollHeight + 2) + 'px';
                    }

                    textarea.style.overflowY = 'hidden';
                    textarea.style.resize = 'none';
                    textarea.addEventListener('input', fit);
                    fit();
                });
            }

            function hasText(item) {
                return Array.prototype.some.call(item.querySelectorAll('input, textarea'), function (field) {
                    return field.value.trim() !== '';
                });
            }

            /**
             * Keeps each list's "shown" count and item numbers current. Lists with a maximum (reasons, questions) can also
             * add and remove items: a new item takes an unused index, and the server drops the gaps when it saves.
             */
            document.querySelectorAll('[data-hp-list]').forEach(function (section) {
                var list = section.querySelector('[data-hp-items]') || section;
                var count = section.querySelector('[data-hp-count]');
                var template = section.querySelector('[data-hp-template]');
                var addButton = section.querySelector('[data-hp-add]');
                var max = parseInt(section.getAttribute('data-hp-max') || '0', 10);
                var nextIndex = 0;

                list.querySelectorAll('[name]').forEach(function (field) {
                    var index = parseInt((field.name.match(/\[(\d+)\]/) || [])[1], 10);
                    nextIndex = isNaN(index) ? nextIndex : Math.max(nextIndex, index + 1);
                });

                function refresh() {
                    var items = list.querySelectorAll('[data-hp-item]');
                    var shown = 0;

                    items.forEach(function (item, position) {
                        var filled = hasText(item);
                        var number = item.querySelector('.hp-item-number');

                        item.classList.toggle('is-empty', !filled);
                        shown += filled ? 1 : 0;

                        if (number) {
                            number.textContent = position + 1;
                        }
                    });

                    count.textContent = max ? shown + ' shown' : shown + ' of ' + items.length + ' shown';

                    if (addButton) {
                        addButton.hidden = items.length >= max;
                    }
                }

                if (addButton && template) {
                    addButton.addEventListener('click', function () {
                        var wrapper = document.createElement('div');

                        wrapper.innerHTML = template.innerHTML.replace(/__INDEX__/g, String(nextIndex++)).trim();

                        var item = wrapper.firstElementChild;

                        list.appendChild(item);
                        fitTextareas(item);
                        refresh();
                        item.querySelector('input, textarea').focus();
                    });
                }

                list.addEventListener('click', function (event) {
                    var remove = event.target.closest('[data-hp-remove]');

                    if (!remove) {
                        return;
                    }

                    var item = remove.closest('[data-hp-item]');

                    if (hasText(item) && !window.confirm('Remove this item? It leaves the website when you save.')) {
                        return;
                    }

                    item.remove();
                    refresh();

                    if (addButton) {
                        addButton.focus();
                    }
                });

                section.addEventListener('input', refresh);
                refresh();
            });

            fitTextareas(document.querySelector('.hp-editor'));

            var links = document.querySelectorAll('.hp-jump a');

            if (!('IntersectionObserver' in window)) {
                return;
            }

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    links.forEach(function (link) {
                        var current = link.hash === '#' + entry.target.id;
                        link.classList.toggle('is-current', current);

                        if (current) {
                            link.setAttribute('aria-current', 'true');
                            link.parentElement.scrollTo({ left: link.offsetLeft - 16, behavior: 'smooth' });
                        } else {
                            link.removeAttribute('aria-current');
                        }
                    });
                });
            }, { rootMargin: '-35% 0px -60% 0px' });

            document.querySelectorAll('.hp-section').forEach(function (section) {
                observer.observe(section);
            });
        })();
    </script>
@endpush
