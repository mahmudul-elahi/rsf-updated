@php
    $homepage = \App\View\HomepageContent::from($settings);
@endphp

<section class="event-contact" dir="rtl">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="event-heading">
                    <h2>פרוייקטים</h2>
                    <a class="button button-primary" href="{{ route('projects.all') }}" wire:navigate>צפה בהכל</a>
                </div>

                @forelse ($eventProjects as $project)
                    <a href="{{ route('projects.show_detail', $project) }}" class="event-item" wire:navigate>
                        <div class="event-item-heading">
                            <h3>{{ Str::limit($project->title, 35, '') }}</h3>
                            <div class="event-link-button"><i class="bi bi-arrow-left-short"></i></div>
                        </div>
                        <p>{{ \App\View\Excerpt::fromHtml($project->description, 250, '') }}</p>
                    </a>
                @empty
                    <p>אין אירועים זמינים כרגע. אנא בדקו מאוחר יותר.</p>
                @endforelse



            </div>

            <div class="col-md-6">
                <livewire:frontend.contact-form form-id="eventContactForm" :title="$homepage['contact_title']"
                    :intro="$homepage['contact_intro']" :submit-text="$homepage['contact_submit']" />
            </div>

        </div>
    </div>
</section>
