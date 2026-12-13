@props(['title', 'items'])

@if ($items !== [])
    <section class="faq-section" dir="rtl">
        <div class="container">
            <h2>{{ $title }}</h2>

            @foreach ($items as $item)
                <details class="faq-item">
                    <summary>
                        <h3>{{ $item['question'] }}</h3>
                        <i class="bi bi-chevron-down" aria-hidden="true"></i>
                    </summary>
                    <p>{{ $item['answer'] }}</p>
                </details>
            @endforeach
        </div>
    </section>

    @include('frontend.includes.json-ld', ['nodes' => [\App\View\StructuredData::faq($items)]])
@endif
