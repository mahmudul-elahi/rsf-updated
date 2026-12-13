@props(['number', 'whatsapp' => false])

@php
    $href = $whatsapp
        ? 'https://wa.me/'.preg_replace('/\D+/', '', $number)
        : \App\View\ContactLinkifier::phoneHref($number);
@endphp

<a href="{{ $href }}" dir="ltr" @if ($whatsapp) target="_blank" rel="noopener noreferrer" @endif {{ $attributes->merge(['class' => 'contact-link']) }}>{{ \App\View\ContactLinkifier::displayPhone($number) }}</a>
