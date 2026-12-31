@php
    $homepage = \App\View\HomepageContent::from($settings);
@endphp

<section class="event-contact" dir="rtl" aria-label="יצירת קשר">
    <div class="container">
        <div class="row">
            @if ($showProjects)
                <div class="md:col-6">
                    <div class="event-heading">
                        <h2>פרויקטים</h2>
                        <a class="button button-primary" href="{{ route('projects.all') }}" wire:navigate>צפה בהכל</a>
                    </div>

                    @forelse ($eventProjects as $project)
                        <a href="{{ route('projects.show_detail', $project) }}" class="event-item" wire:navigate>
                            <div class="event-item-heading">
                                <h3>{{ $project->title }}</h3>
                                <div class="event-link-button"><i class="bi bi-arrow-left-short"></i></div>
                            </div>
                            <p>{{ \App\View\Excerpt::fromHtml($project->description, 180) }}</p>
                        </a>
                    @empty
                        <p>אין אירועים זמינים כרגע. אנא בדקו מאוחר יותר.</p>
                    @endforelse
                </div>
            @else
                <div class="md:col-6 contact-invite">
                    <h2>{{ $homepage['contact_title'] }}</h2>
                    <p>{{ $homepage['contact_intro'] }}</p>
                    <ul>
                        @if (! empty($settings['contact_phone']))
                            <li><i class="bi bi-telephone" aria-hidden="true"></i> <x-frontend.phone-link :number="$settings['contact_phone']" /></li>
                        @endif
                        @if (! empty($settings['contact_email']))
                            <li><i class="bi bi-envelope" aria-hidden="true"></i> <x-frontend.email-link :address="$settings['contact_email']" /></li>
                        @endif
                    </ul>
                </div>
            @endif

            <div class="md:col-6">
                <livewire:frontend.contact-form form-id="eventContactForm" :title="$showProjects ? $homepage['contact_title'] : ''"
                    :intro="$showProjects ? $homepage['contact_intro'] : ''" :submit-text="$homepage['contact_submit']" />
            </div>

        </div>
    </div>
</section>
