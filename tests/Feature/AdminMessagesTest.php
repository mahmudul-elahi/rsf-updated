<?php

use App\Mail\AdminEmailReply;
use App\Models\Email;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;

test('the sidebar and inbox show how many messages are unread', function (): void {
    Email::factory()->count(2)->create(['is_read' => false]);
    Email::factory()->create(['is_read' => true]);

    $response = $this->actingAs(admin())->get(route('emails.index'));

    $response->assertOk()
        ->assertSee('title="Unread messages">2</span>', escape: false)
        ->assertSee('2 of 3 messages unread.');
});

test('the sidebar shows no unread badge when every message is read', function (): void {
    Email::factory()->create(['is_read' => true]);

    $response = $this->actingAs(admin())->get(route('dashboard'));

    $response->assertOk()
        ->assertDontSee('title="Unread messages"', escape: false)
        ->assertSee('no unread messages');
});

test('each inbox message links to the message and asks before deleting it', function (): void {
    $email = Email::factory()->create();

    $response = $this->actingAs(admin())->get(route('emails.index'));

    $response->assertOk()
        ->assertSee('href="'.route('emails.show', $email).'"', escape: false)
        ->assertSeeInOrder(['action="'.route('emails.destroy', $email).'"', 'data-confirm="Delete this message?"'], escape: false);
});

test('an empty inbox explains where messages come from', function (): void {
    $response = $this->actingAs(admin())->get(route('emails.index'));

    $response->assertOk()->assertSee('No messages yet.');
});

test('deleted messages are listed in the trash and not in the inbox', function (): void {
    $kept = Email::factory()->create(['full_name' => 'Kept Sender']);
    $deleted = Email::factory()->create(['full_name' => 'Deleted Sender']);

    $this->actingAs($admin = admin())->delete(route('emails.destroy', $deleted))->assertRedirect();

    $this->actingAs($admin)->get(route('emails.index'))->assertSee($kept->full_name)->assertDontSee($deleted->full_name);
    $this->actingAs($admin)->get(route('emails.trash'))->assertOk()->assertSee($deleted->full_name)->assertDontSee($kept->full_name);
});

test('a deleted message can be restored to the inbox', function (): void {
    $email = Email::factory()->create();
    $email->delete();

    $this->actingAs(admin())->patch(route('emails.restore', $email))->assertRedirect();

    expect($email->refresh()->trashed())->toBeFalse();
});

test('only a message already in the trash can be deleted for good', function (): void {
    $inboxMessage = Email::factory()->create();
    $trashedMessage = Email::factory()->create();
    $trashedMessage->delete();

    $this->actingAs($admin = admin())->delete(route('emails.force-destroy', $inboxMessage))->assertNotFound();
    $this->actingAs($admin)->delete(route('emails.force-destroy', $trashedMessage))->assertRedirect();

    expect(Email::withTrashed()->pluck('id')->all())->toBe([$inboxMessage->id]);
});

test('messages are removed for good after their time in the trash', function (): void {
    $expired = Email::factory()->create();
    $recent = Email::factory()->create();
    $inbox = Email::factory()->create();

    $this->travel(-(Email::TRASH_DAYS + 1))->days();
    $expired->delete();
    $this->travelBack();
    $recent->delete();

    $this->artisan('model:prune', ['--model' => Email::class])->assertSuccessful();

    expect(Email::withTrashed()->pluck('id')->sort()->values()->all())->toBe([$recent->id, $inbox->id]);
});

test('the trash is only for the admin', function (): void {
    $this->get(route('emails.trash'))->assertRedirect(route('login'));
});

test('a message without an email address offers a call instead of a reply form', function (): void {
    $email = Email::factory()->create(['email' => null, 'details' => '', 'company_name' => 'מוזיאון העיר', 'phone' => '050-1234567']);

    $this->actingAs(admin())->get(route('emails.show', $email))
        ->assertOk()
        ->assertSee('href="tel:0501234567"', escape: false)
        ->assertDontSee('name="recipient_email"', escape: false);
    $this->get(route('emails.index'))->assertSee('מוזיאון העיר, 050-1234567');
});

test('a reply is emailed to the visitor', function (): void {
    Mail::fake();
    $email = Email::factory()->create();

    $this->actingAs(admin())
        ->post(route('emails.reply', $email), ['recipient_email' => 'visitor@example.com', 'subject' => 'Re: Your inquiry', 'message' => 'Thank you'])
        ->assertRedirect(route('emails.show', $email))
        ->assertSessionHas('success');

    Mail::assertSent(AdminEmailReply::class, fn (AdminEmailReply $mail): bool => $mail->hasTo('visitor@example.com') && $mail->messageBody === 'Thank you');
});

test('a reply that cannot be sent keeps the written text and tells the admin', function (): void {
    Exceptions::fake();
    Mail::shouldReceive('to')->andThrow(new TransportException('SMTP is down'));
    $email = Email::factory()->create();

    $this->actingAs(admin())
        ->from(route('emails.show', $email))
        ->post(route('emails.reply', $email), ['recipient_email' => 'visitor@example.com', 'subject' => 'Re: Your inquiry', 'message' => 'A long reply'])
        ->assertRedirect(route('emails.show', $email))
        ->assertSessionHas('error', 'The reply could not be sent. Check the mail settings and try again.')
        ->assertSessionHasInput('message', 'A long reply');

    Exceptions::assertReported(TransportException::class);
});
