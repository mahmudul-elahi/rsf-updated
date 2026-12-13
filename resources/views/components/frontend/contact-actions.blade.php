@props(['settings'])

<div class="contact-actions">
    <a href="{{ route('contact.index') }}" class="button button-primary" wire:navigate>לתיאום ייעוץ חינם</a>

    @if (! empty($settings['contact_phone']))
        <span><i class="bi bi-telephone" aria-hidden="true"></i> <x-frontend.phone-link :number="$settings['contact_phone']" /></span>
    @endif

    @if (! empty($settings['contact_email']))
        <span><i class="bi bi-envelope" aria-hidden="true"></i> <x-frontend.email-link :address="$settings['contact_email']" /></span>
    @endif
</div>
