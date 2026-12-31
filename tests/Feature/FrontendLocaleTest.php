<?php

use App\Models\Accessibility;
use App\Models\Blog;
use Livewire\Livewire;

test('public pages declare a right-to-left Hebrew document', function (): void {
    $this->get(route('contact.index'))
        ->assertOk()
        ->assertSee('<html lang="he" dir="rtl"', escape: false);
});

test('public form errors are shown in Hebrew', function (): void {
    app()->setLocale('he');

    Livewire::test('frontend.contact-form')
        ->call('requestPrivacyConfirmation')
        ->assertHasErrors(['full_name', 'phone'])
        ->assertSee('יש למלא את השדה שם מלא.')
        ->assertSee('יש למלא את השדה טלפון.')
        ->assertSee('יש למלא את השדה שם האתר.');
});

test('missing pages return a Hebrew 404 page', function (): void {
    $this->get('/no-such-page')
        ->assertNotFound()
        ->assertSee('העמוד לא נמצא');
});

test('the results counter is shown in Hebrew', function (): void {
    Accessibility::factory()->count(30)->create();

    $this->get(route('accessibility.index'))
        ->assertOk()
        ->assertSee('מתוך 30 תוצאות')
        ->assertDontSee('Showing');
});

test('blog excerpts show plain text without HTML entities', function (): void {
    Blog::factory()->create(['description' => '<p>&nbsp;משפט ראשון.</p><p>משפט שני.</p>']);

    $this->get(route('blogs.all'))
        ->assertOk()
        ->assertSee('משפט ראשון. משפט שני.')
        ->assertDontSee('nbsp');
});
