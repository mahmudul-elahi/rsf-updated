@props(['html'])

<div {{ $attributes->merge(['class' => 'rich-content']) }}>
    {!! \App\View\ContactLinkifier::linkify($html) !!}
</div>
