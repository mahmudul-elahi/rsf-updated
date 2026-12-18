<?php

use App\Enums\ProfileLinkType;
use App\Models\TeamMember;
use App\View\ImageSize;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public TeamMember $teamMember;

    public function mount(): void
    {
        abort_unless($this->teamMember->hasPublicProfile(), 404);
    }

    public function render(): View
    {
        $author = $this->teamMember;
        $title = trim($author->name.($author->role ? ' – '.$author->role : ''));

        return $this->view([
            'author' => $author,
            'blogs' => $author->blogs()->published()->latest('published_at')->get(['id', 'heading', 'slug']),
            'linkGroups' => collect($author->links)->groupBy('type'),
        ])->title($title)->layoutData([
            'description' => Str::limit($author->summary ?: $title, 160),
            'image' => $author->photo,
            'type' => 'profile',
            'keywords' => implode(', ', $author->expertiseList()),
            'schema' => [
                StructuredData::profilePage($author),
                StructuredData::breadcrumbs([[$author->name, url()->current()]]),
            ],
        ]);
    }
};
?>

<div>
    <section class="product-details-page author-page" dir="rtl">
        <div class="container">
            <div class="author-header">
                @if ($author->photo)
                    <img src="{{ asset($author->photo) }}" {{ ImageSize::attributes($author->photo) }} alt="{{ $author->name }}">
                @endif

                <div>
                    <h1>{{ $author->name }}</h1>
                    <p class="team-role">{{ $author->role }}</p>
                    <p>{{ $author->summary }}</p>

                    <ul class="author-contact">
                        @if ($author->phone)
                            <li><i class="bi bi-telephone" aria-hidden="true"></i> <x-frontend.phone-link :number="$author->phone" /></li>
                        @endif
                        @if ($author->email)
                            <li><i class="bi bi-envelope" aria-hidden="true"></i> <x-frontend.email-link :address="$author->email" /></li>
                        @endif
                        @if ($author->linkedin_url)
                            <li><i class="bi bi-linkedin" aria-hidden="true"></i> <a href="{{ $author->linkedin_url }}" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
                        @endif
                        <li><i class="bi bi-house-door" aria-hidden="true"></i> <a href="{{ route('home') }}" wire:navigate>RSF Israel</a></li>
                    </ul>
                </div>
            </div>

            <div class="product-topics">
                @if (filled($author->background))
                    <div class="product-topic">
                        <h2>רקע מקצועי</h2>
                        <x-frontend.rich-content :html="$author->background" />
                    </div>
                @endif

                @foreach (['תחומי מומחיות' => $author->expertiseList(), 'השכלה, הכשרות והסמכות' => $author->educationList()] as $heading => $items)
                    @if ($items !== [])
                        <div class="product-topic">
                            <h2>{{ $heading }}</h2>
                            <ul>
                                @foreach ($items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach

                @foreach (ProfileLinkType::cases() as $type)
                    @if ($linkGroups->has($type->value))
                        <div class="product-topic">
                            <h2>{{ $type->label() }}</h2>
                            <ul>
                                @foreach ($linkGroups[$type->value] as $link)
                                    <li><a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer">{{ $link['title'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach

                @if ($blogs->isNotEmpty())
                    <div class="product-topic author-articles">
                        <h2>מאמרים באתר</h2>
                        <ul>
                            @foreach ($blogs as $blog)
                                <li><a href="{{ route('blogs.show_detail', $blog) }}" wire:navigate>{{ $blog->heading }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
