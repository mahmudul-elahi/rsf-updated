@props(['html'])

<div {{ $attributes->merge(['class' => 'rich-content']) }}>
    {!! \App\View\ImageSize::addTo(\App\View\ContactLinkifier::linkify(\App\View\HeadingOutline::normalize(\App\View\RichText::clean($html)))) !!}
</div>
