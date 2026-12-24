<?php

use App\Models\Blog;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;

function runSearchTitlesMigration(): void
{
    (require database_path('migrations/2026_12_24_172332_improve_search_titles_descriptions_and_links.php'))->up();
}

it('improves old titles but keeps those changed in the admin', function (): void {
    $old = Project::factory()->create(['slug' => 'ראש-הנקרה', 'meta_title' => 'ראש הנקרה']);
    $edited = Project::factory()->create(['slug' => 'גן-לאומי-מצדה', 'meta_title' => 'גן לאומי מצדה - כותרת מהניהול']);

    runSearchTitlesMigration();

    expect($old->refresh()->meta_title)->toBe('מדריך קולי בראש הנקרה בשש שפות')
        ->and($edited->refresh()->meta_title)->toBe('גן לאומי מצדה - כותרת מהניהול');
});

it('removes a dead link and leftover text', function (): void {
    $project = Project::factory()->create(['client_website' => 'https://www.mirrorsway.org/twol.htm']);
    $blog = Blog::factory()->create(['meta_description' => "תשובות לשאלות נפוצות.\r\n\r\nמילות מפתח:"]);

    runSearchTitlesMigration();

    expect($project->refresh()->client_website)->toBeNull()
        ->and($blog->refresh()->meta_description)->toBe('תשובות לשאלות נפוצות.');
});

it('suggests related items by address and skips missing ones', function (): void {
    $product = Product::factory()->create(['slug' => 'מדריך-קולי-trend']);
    $blog = Blog::factory()->create(['slug' => 'הסיור-התחיל-חצי-מהקבוצה-לא-שמעה-כלום']);

    runSearchTitlesMigration();

    expect($blog->refresh()->related_items)->toBe(["product:{$product->id}"]);
});

it('links the unlinked pages in the footer once', function (): void {
    Menu::create(['name' => 'דף הבית', 'type' => 'home', 'order' => 1, 'is_active' => true, 'show_in_footer' => true]);
    Page::factory()->create(['slug' => 'פתרונות-הדרכה-קולית-לאתרי-מורשת']);

    runSearchTitlesMigration();
    runSearchTitlesMigration();

    expect(Menu::where('show_in_header', false)->where('show_in_footer', true)->pluck('name')->all())
        ->toBe(['תרגום סימולטני בזמן אמת', 'אוזניות אישיות', 'הדרכה קולית לאתרי מורשת']);
});
