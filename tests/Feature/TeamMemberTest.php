<?php

use App\Enums\ProfileLinkType;
use App\Models\Blog;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

/**
 * @return array<string, mixed>
 */
function teamMemberInput(array $overrides = []): array
{
    return [
        'name' => 'ישראל ישראלי',
        'role' => 'בעלים',
        'summary' => 'תקציר מקצועי',
        'background' => '<p>רקע</p>',
        'expertise' => "אודיו גייד\r\n\r\nהפקת תוכן",
        'education' => 'תואר ראשון',
        'links' => [
            ['type' => ProfileLinkType::PODCAST->value, 'title' => 'פרק בפודקאסט', 'url' => 'https://example.com/podcast'],
            ['type' => ProfileLinkType::PROJECT->value, 'title' => null, 'url' => null],
        ],
        'email' => 'owner@example.com',
        'phone' => '050-1234567',
        'linkedin_url' => 'https://www.linkedin.com/in/example/',
        'is_published' => '1',
        'has_profile' => '1',
        ...$overrides,
    ];
}

it('creates an author page with matching Person data and linked articles', function (): void {
    $this->actingAs(admin())
        ->post(route('team-members.store'), teamMemberInput(['photo' => UploadedFile::fake()->image('photo.jpg')]))
        ->assertSessionHasNoErrors();

    $author = TeamMember::sole();
    $blog = Blog::factory()->create(['author_id' => $author->id, 'heading' => 'מאמר של המחבר']);
    Blog::factory()->create(['heading' => 'מאמר אחר']);

    expect($author->links)->toHaveCount(1);
    publicDisk()->assertExists(str_replace('storage/', '', $author->photo));

    $html = $this->get(route('authors.show', $author))
        ->assertOk()
        ->assertSeeInOrder(['ישראל ישראלי', 'בעלים', 'תקציר מקצועי', 'owner@example.com', 'linkedin.com/in/example', 'רקע', 'אודיו גייד', 'הפקת תוכן', 'תואר ראשון', 'פודקאסטים', 'https://example.com/podcast', 'מאמר של המחבר'], false)
        ->assertDontSee('מאמר אחר')
        ->getContent();

    preg_match('/<script type="application\/ld\+json">(\{[^<]*ProfilePage.*?)<\/script>/s', $html, $matches);
    $person = collect(json_decode($matches[1], true)['@graph'])->firstWhere('@type', 'ProfilePage')['mainEntity'];

    expect($person)
        ->name->toBe('ישראל ישראלי')
        ->jobTitle->toBe('בעלים')
        ->knowsAbout->toBe(['אודיו גייד', 'הפקת תוכן'])
        ->sameAs->toBe(['https://www.linkedin.com/in/example/'])
        ->worksFor->toBe(['@id' => url('/').'#organization']);

    $this->get(route('blogs.show_detail', $blog))
        ->assertSee('rel="author"', false)
        ->assertSee('"author":{"@type":"Person","@id":"'.$person['@id'].'"', false);
    $this->get(route('sitemap'))->assertSee('/authors/', false);
});

it('keeps a hidden author off the site', function (): void {
    $author = TeamMember::factory()->author()->hidden()->create(['name' => 'מחבר מוסתר']);
    $blog = Blog::factory()->create(['author_id' => $author->id]);

    $this->get(route('authors.show', $author))->assertNotFound();
    $this->get(route('blogs.show_detail', $blog))->assertOk()->assertDontSee('מחבר מוסתר')->assertSee('"author":{"@id":', false);
    $this->get(route('sitemap'))->assertDontSee('/authors/', false);
});

it('describes an author page by name and role when the summary is empty', function (): void {
    $author = TeamMember::factory()->author()->create(['name' => 'ישראל ישראלי', 'role' => 'בעלים', 'summary' => '']);

    $this->get(route('authors.show', $author))->assertSee('<meta name="description" content="ישראל ישראלי – בעלים">', false);
});

it('gives no author page to a team member without a profile', function (): void {
    $this->get(route('authors.show', TeamMember::factory()->create()))->assertNotFound();
});

it('requires a role and a summary only before a person is shown', function (): void {
    $this->actingAs(admin());

    $this->post(route('team-members.store'), teamMemberInput(['role' => null, 'summary' => null]))->assertSessionHasErrors(['role', 'summary']);
    $this->post(route('team-members.store'), teamMemberInput(['role' => null, 'summary' => null, 'is_published' => null]))->assertSessionHasNoErrors();

    expect(TeamMember::sole()->is_published)->toBeFalse();
});

it('rejects unsafe and incomplete links', function (): void {
    $this->actingAs(admin())->post(route('team-members.store'), teamMemberInput([
        'linkedin_url' => 'javascript:alert(1)',
        'links' => [['type' => 'project', 'title' => 'קישור', 'url' => 'javascript:alert(1)'], ['type' => 'other', 'title' => 'ללא כתובת', 'url' => null]],
    ]))->assertSessionHasErrors(['linkedin_url', 'links.0.url', 'links.1.url']);
});

it('replaces the photo and keeps the articles when a person is deleted', function (): void {
    Storage::disk('public')->put('team/old.jpg', 'old');
    $author = TeamMember::factory()->author()->create(['photo' => 'storage/team/old.jpg']);
    $blog = Blog::factory()->create(['author_id' => $author->id]);
    $this->actingAs(admin());

    $this->put(route('team-members.update', $author), teamMemberInput(['photo' => UploadedFile::fake()->image('new.jpg')]))->assertSessionHasNoErrors();
    $photo = str_replace('storage/', '', $author->fresh()->photo);
    publicDisk()->assertMissing('team/old.jpg')->assertExists($photo);

    $this->get(route('team-members.index'))->assertOk()->assertSee('ישראל ישראלי');
    $this->get(route('team-members.edit', $author))->assertOk()->assertSee('https://example.com/podcast', false);

    $this->delete(route('team-members.destroy', $author));
    publicDisk()->assertMissing($photo);
    expect($blog->fresh()->author_id)->toBeNull();
});

it('lets only people with an author page write articles', function (): void {
    $member = TeamMember::factory()->create();
    $author = TeamMember::factory()->author()->create();
    $blog = Blog::factory()->create();
    $input = ['heading' => $blog->heading, 'description' => 'תוכן'];
    $this->actingAs(admin());

    $this->put(route('blogs.update', $blog), [...$input, 'author_id' => $member->id])->assertSessionHasErrors('author_id');
    $this->put(route('blogs.update', $blog), [...$input, 'author_id' => $author->id])->assertSessionHasNoErrors();

    expect($blog->fresh()->author_id)->toBe($author->id);
    $this->get(route('blogs.edit', $blog))->assertOk()->assertSee('value="'.$author->id.'" selected', false);
});
