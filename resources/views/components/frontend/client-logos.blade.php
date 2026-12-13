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
                                <img src="{{ asset($client->logo) }}" {{ \App\View\ImageSize::attributes($client->logo) }} alt="{{ $client->name }}" loading="lazy">
                            </a>
                        @else
                            <img src="{{ asset($client->logo) }}" {{ \App\View\ImageSize::attributes($client->logo) }} alt="{{ $client->name }}" loading="lazy">
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
