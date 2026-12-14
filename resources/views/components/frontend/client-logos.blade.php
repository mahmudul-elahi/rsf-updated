@props(['title', 'clients'])

@if ($clients->isNotEmpty())
    <section class="client-logos" dir="rtl">
        <div class="container">
            <h2>{{ $title }}</h2>
            <ul>
                @foreach ($clients as $client)
                    <li>
                        @if ($client->website)
                            <a href="{{ $client->website }}" target="_blank" rel="noopener noreferrer">
                        @endif
                        @if ($client->logo)
                            <img src="{{ asset($client->logo) }}" {{ \App\View\ImageSize::attributes($client->logo) }} alt="{{ $client->name }}" loading="lazy">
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
