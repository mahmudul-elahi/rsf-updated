<?php

use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\View\HeadingOutline;

it('shows the chosen products and articles in order with contact options below the text', function (): void {
    Setting::create(['key' => 'contact_phone', 'value' => '050-1234567']);
    $product = Product::factory()->create(['heading' => 'מוצר קשור']);
    $blog = Blog::factory()->create(['heading' => 'מאמר קשור']);
    $page = Page::factory()->create(['content' => '<p>תוכן השירות</p>']);

    $this->actingAs(admin())->put(route('pages.update', $page), [
        'title' => $page->title,
        'content' => $page->content,
        'related_items' => ["blog:{$blog->id}", null, "product:{$product->id}", null],
        'show_contact' => '1',
    ])->assertSessionHasNoErrors();

    $this->get(route('pages.show_detail', $page))->assertOk()->assertSeeInOrder([
        'תוכן השירות', 'contact-actions', 'tel:0501234567',
        route('blogs.show_detail', $blog), 'מאמר קשור', route('products.show_detail', $product), 'מוצר קשור',
    ], false);
    $this->get(route('pages.create'))->assertOk()->assertSee('name="redirect_to"', false);
    $this->get(route('pages.edit', $page))->assertOk()->assertSee('value="product:'.$product->id.'" selected', false);

    $product->delete();
    $this->get(route('pages.show_detail', $page))->assertOk()->assertDontSee('מוצר קשור')->assertSee('מאמר קשור');
});

it('shows no related items or contact options by default', function (): void {
    $this->get(route('pages.show_detail', Page::factory()->create()))
        ->assertOk()
        ->assertDontSee('service-layout', false)
        ->assertDontSee('contact-actions', false);
});

it('redirects a replaced page permanently and removes it from the sitemap', function (): void {
    $target = Page::factory()->create(['slug' => 'חוויית-מבקר']);
    $old = Page::factory()->create(['slug' => 'old-page']);

    $this->actingAs(admin())->put(route('pages.update', $old), [
        'title' => $old->title, 'content' => $old->content, 'redirect_to' => "page:{$target->id}",
    ])->assertSessionHasNoErrors();
    $old->refresh();

    $this->get(route('pages.show_detail', $old))->assertStatus(301)->assertRedirect(route('pages.show_detail', $target));
    $this->get(route('sitemap'))->assertDontSee($old->slug);

    $target->delete();
    $this->get(route('pages.show_detail', $old))->assertOk();
});

it('rejects redirects that would loop and unknown items', function (): void {
    $page = Page::factory()->create();
    $redirecting = Page::factory()->create(['redirect_to' => "page:{$page->id}"]);
    $input = ['title' => $page->title, 'content' => 'תוכן'];
    $this->actingAs(admin());

    foreach (["page:{$page->id}", "page:{$redirecting->id}", 'https://example.com'] as $target) {
        $this->put(route('pages.update', $page), [...$input, 'redirect_to' => $target])->assertSessionHasErrors('redirect_to');
    }

    $this->put(route('pages.update', $page), [...$input, 'related_items' => ['product:999']])->assertSessionHasErrors('related_items.0');
});

it('drops empty paragraphs and list items from editor content', function (): void {
    expect(HeadingOutline::normalize('<p>א</p><p>&nbsp;</p><ul><li>ב</li><li>&nbsp;</li></ul><p><br></p><p><img src="x.png"></p>'))
        ->toBe('<p>א</p><ul><li>ב</li></ul><p><img src="x.png"></p>');
});

it('shows one details box and the shared introduction on the contact page', function (): void {
    Setting::create(['key' => 'contact_email', 'value' => 'info@example.com']);
    Setting::create(['key' => 'homepage', 'value' => json_encode(['contact_intro' => 'פתיח הטופס', 'contact_submit' => 'שליחה'])]);

    $html = $this->get(route('contact.index'))
        ->assertOk()
        ->assertSeeInOrder(['contact-details-box', 'mailto:info@example.com', 'פתיח הטופס', 'שליחה'], false)
        ->assertDontSee('קבלו ייעוץ חינם!')
        ->getContent();

    expect(substr_count($html, 'contact-details-box'))->toBe(1);
});
