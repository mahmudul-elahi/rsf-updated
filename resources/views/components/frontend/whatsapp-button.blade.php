@props(['number'])

@php($digits = preg_replace('/\D+/', '', $number ?? ''))

@if ($digits !== '')
    <a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener noreferrer"
        {{ $attributes->merge(['class' => 'whatsapp-float']) }} aria-label="דברו איתנו בוואטסאפ" title="דברו איתנו בוואטסאפ">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>
@endif
