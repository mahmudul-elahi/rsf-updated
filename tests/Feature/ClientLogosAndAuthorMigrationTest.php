<?php

use App\Models\Client;
use App\Models\Page;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Storage;

const RSF_NEW_CLIENT = 'החברה לפיתוח קיסריה אדמונד בנימין דה רוטשילד';

function runClientLogosAndAuthorMigration(): void
{
    (require database_path('migrations/2026_12_24_161745_update_client_logos_and_publish_author_page.php'))->up();
}

it('replaces the removed clients with the new one in the same place', function (): void {
    Storage::fake('public')->put('clients/old.webp', 'old logo');
    Client::factory()->create(['name' => 'ראש הנקרה', 'sort_order' => 4]);
    Client::factory()->create(['name' => 'מרכז המבקרים נמל קיסריה', 'logo' => 'storage/clients/old.webp', 'sort_order' => 5]);
    Client::factory()->create(['name' => 'בית ויצמן', 'sort_order' => 6]);
    Client::factory()->create(['name' => 'בית עגנון', 'sort_order' => 7]);
    Client::factory()->create(['name' => 'מוזיאון לאמנות יהודית ע"ש וולפסון', 'logo' => null, 'sort_order' => 9]);

    runClientLogosAndAuthorMigration();
    runClientLogosAndAuthorMigration();

    expect(Client::ordered()->pluck('name')->all())->toBe(['ראש הנקרה', RSF_NEW_CLIENT, 'בית עגנון']);
    publicDisk()->assertMissing('clients/old.webp');
    expect(public_path((string) Client::where('name', RSF_NEW_CLIENT)->value('logo')))->toBeFile();
});

it('gives Rosh Hanikra its new logo and keeps its details', function (): void {
    $client = Client::factory()->create(['name' => 'ראש הנקרה', 'logo' => 'storage/clients/old.webp', 'website' => 'https://example.com', 'sort_order' => 4]);

    (require database_path('migrations/2026_12_27_112454_use_new_rosh_hanikra_logo.php'))->up();

    expect($client->refresh())->website->toBe('https://example.com')->sort_order->toBe(4)
        ->and(public_path((string) $client->logo))->toBeFile()->toEndWith('rosh-hanikra-tourism.webp')
        ->and(Client::count())->toBe(1);
});

it('publishes the author page without replacing texts written in the admin', function (): void {
    $author = TeamMember::factory()->author()->hidden()->create(['slug' => 'אודי-לנדאו', 'role' => null, 'summary' => 'טקסט שנכתב בניהול']);

    runClientLogosAndAuthorMigration();

    $this->get(route('authors.show', $author))->assertOk()->assertSee('בעלים, RSF Israel AV')->assertSee('טקסט שנכתב בניהול');
});

it('points links in the content to the address with www', function (): void {
    $page = Page::factory()->create(['content' => '<a href="http://rsf-israel.com/contact">א</a> <a href="https://www.rsf-israel.com/about">ב</a> udi@rsf-israel.com']);

    runClientLogosAndAuthorMigration();

    expect($page->refresh()->content)->toBe('<a href="https://www.rsf-israel.com/contact">א</a> <a href="https://www.rsf-israel.com/about">ב</a> udi@rsf-israel.com');
});
