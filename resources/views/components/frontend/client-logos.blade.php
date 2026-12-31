@props(['title', 'clients'])

@if (\App\View\SiteSettings::showsClientLogos() && $clients->isNotEmpty())
    <section class="client-logos" dir="rtl">
        <div class="container">
            <h2>{{ $title }}</h2>
            {{-- Two rows, however many logos there are; a handful stays on one --}}
            <ul style="--logo-columns: {{ $clients->count() > 5 ? (int) ceil($clients->count() / 2) : $clients->count() }}">
                @foreach ($clients as $client)
                    <li>
                        @if ($client->website)
                            <a href="{{ $client->website }}" target="_blank" rel="noopener noreferrer">
                        @endif
                        @if ($client->logo)
                            <img src="{{ asset($client->logo) }}" {{ \App\View\ImageSize::attributes($client->logo) }} alt="{{ $client->name }}" loading="lazy" @class(['is-tall' => \App\View\ImageSize::isTall($client->logo)])>
                        @else
                            <span class="client-name" dir="auto">{{ $client->name }}</span>
                        @endif
                        @if ($client->website)
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
