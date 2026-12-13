@props(['address'])

<a href="mailto:{{ $address }}" dir="ltr" {{ $attributes->merge(['class' => 'contact-link']) }}>{{ $address }}</a>
