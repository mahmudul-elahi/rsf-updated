@props(['html'])

<div {{ $attributes->merge(['class' => 'rich-content']) }}>
    {!! \App\View\ContactLinkifier::linkify(\App\View\HeadingOutline::normalize($html)) !!}
</div>
