<?php

use App\Models\Email;

test('the sidebar and inbox show how many messages are unread', function () {
    Email::factory()->count(2)->create(['is_read' => false]);
    Email::factory()->create(['is_read' => true]);

    $response = $this->actingAs(admin())->get(route('emails.index'));

    $response->assertOk()
        ->assertSee('title="Unread messages">2</span>', escape: false)
        ->assertSee('2 of 3 messages unread.');
});

test('the sidebar shows no unread badge when every message is read', function () {
    Email::factory()->create(['is_read' => true]);

    $response = $this->actingAs(admin())->get(route('dashboard'));

    $response->assertOk()
        ->assertDontSee('title="Unread messages"', escape: false)
        ->assertSee('no unread messages');
});

test('each inbox message links to the message and asks before deleting it', function () {
    $email = Email::factory()->create();

    $response = $this->actingAs(admin())->get(route('emails.index'));

    $response->assertOk()
        ->assertSee('href="'.route('emails.show', $email).'"', escape: false)
        ->assertSeeInOrder(['action="'.route('emails.destroy', $email).'"', 'data-confirm="Delete this message?"'], escape: false);
});

test('an empty inbox explains where messages come from', function () {
    $response = $this->actingAs(admin())->get(route('emails.index'));

    $response->assertOk()->assertSee('No messages yet.');
});
