<?php

use App\Models\Blog;
use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Tags\Tag;

function runDatabaseRepairMigration(): void
{
    (require database_path('migrations/2026_12_31_155805_restore_missing_keys_and_use_innodb.php'))->up();
}

it('gives an old database its lost keys back', function (): void {
    Schema::table('settings', fn (Blueprint $table) => $table->dropUnique(['key']));
    Schema::table('products', fn (Blueprint $table) => $table->dropForeign(['product_category_id']));
    Schema::table('sessions', function (Blueprint $table): void {
        $table->dropPrimary();
        $table->dropIndex(['last_activity']);
    });

    runDatabaseRepairMigration();
    runDatabaseRepairMigration();

    expect(Schema::hasIndex('settings', ['key'], 'unique'))->toBeTrue()
        ->and(Schema::hasForeignKey('products', ['product_category_id']))->toBeTrue()
        ->and(Schema::hasIndex('sessions', ['id'], 'primary'))->toBeTrue()
        ->and(Schema::hasIndex('sessions', ['last_activity']))->toBeTrue();
});

it('removes only the double and lost rows that the keys would have refused', function (): void {
    Schema::table('products', fn (Blueprint $table) => $table->dropForeign(['product_category_id']));
    Schema::table('taggables', function (Blueprint $table): void {
        $table->dropForeign(['tag_id']);
        $table->dropUnique(['tag_id', 'taggable_id', 'taggable_type']);
    });
    $article = Blog::factory()->create();
    $article->syncTags(['מדריך קולי', 'אוזניות']);
    [$first, $second] = Tag::orderBy('id')->pluck('id')->all();
    $keyword = ['taggable_type' => $article->getMorphClass(), 'taggable_id' => $article->id];
    DB::table('taggables')->insert([['tag_id' => $first, ...$keyword], ['tag_id' => $first, ...$keyword], ['tag_id' => 999, ...$keyword]]);
    $product = Product::factory()->create(['product_category_id' => 999]);

    runDatabaseRepairMigration();

    expect(DB::table('taggables')->orderBy('tag_id')->pluck('tag_id')->all())->toBe([$first, $second])
        ->and($product->refresh()->product_category_id)->toBeNull();
});
