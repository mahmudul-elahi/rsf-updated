<?php

use App\Models\Accessibility;
use App\Models\Blog;
use Livewire\Livewire;

test('public pages declare a right-to-left Hebrew document', function () {
    $this->get(route('contact.index'))
        ->assertOk()
        ->assertSee('<html lang="he" dir="rtl"', escape: false);
});

test('public form errors are shown in Hebrew', function () {
    $this->post(route('contact.store'), [])
        ->assertSessionHasErrors(['full_name' => 'יש למלא את השדה שם מלא.']);
});

test('contact form errors stay in Hebrew after a Livewire update', function () {
    app()->setLocale('he');

    Livewire::test('frontend.contact-form')
        ->call('requestPrivacyConfirmation')
        ->assertHasErrors('email')
        ->assertSee('יש למלא את השדה אימייל.');
});

test('missing pages return a Hebrew 404 page', function () {
    $this->get('/no-such-page')
        ->assertNotFound()
        ->assertSee('העמוד לא נמצא');
});

test('the results counter is shown in Hebrew', function () {
    Accessibility::factory()->count(30)->create();

    $this->get(route('accessibility.index'))
        ->assertOk()
        ->assertSee('מתוך 30 תוצאות')
        ->assertDontSee('Showing');
});

test('blog excerpts show plain text without HTML entities', function () {
    Blog::factory()->create(['description' => '<p>&nbsp;משפט ראשון.</p><p>משפט שני.</p>']);

    $this->get(route('blogs.all'))
        ->assertOk()
        ->assertSee('משפט ראשון. משפט שני.')
        ->assertDontSee('nbsp');
});
