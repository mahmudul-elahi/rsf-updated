<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const string PRODUCT_SLUG = 'אפליקציית-סמארטפון';

    /** Articles whose photos show visitors using their own phones. */
    private const array ARTICLE_SLUGS = [
        'אפליקציית-הדרכה-למוזיאון-או-מרכז-מבקרים-איך-בוחרים-פתרון-נכון',
        'סיור-שמע-דיגיטלי-מבוסס-qr-בלי-אפליקציה-בלי-ציוד-בכל-שפה',
    ];

    /**
     * The photos are copied, so removing one from the product does not affect its article.
     */
    public function up(): void
    {
        $product = DB::table('products')->where('slug', self::PRODUCT_SLUG)->first();

        if (! $product || ! empty(json_decode($product->gallery ?? '[]', true))) {
            return;
        }

        $disk = Storage::disk('public');
        $gallery = [];

        foreach (self::ARTICLE_SLUGS as $index => $slug) {
            $source = Str::after((string) DB::table('blogs')->where('slug', $slug)->value('image'), 'storage/');

            if ($source !== '' && $disk->exists($source)) {
                $path = $this->path($index, $source);
                $disk->copy($source, $path);
                $gallery[] = 'storage/'.$path;
            }
        }

        if ($gallery !== []) {
            DB::table('products')->where('id', $product->id)->update(['gallery' => json_encode($gallery)]);
        }
    }

    public function down(): void
    {
        $product = DB::table('products')->where('slug', self::PRODUCT_SLUG)->first();

        if ($product === null) {
            return;
        }

        $gallery = json_decode($product->gallery ?? '[]', true) ?: [];
        $added = array_filter($gallery, fn (string $image): bool => str_contains($image, 'products/smartphone-visitors-'));

        foreach ($added as $image) {
            Storage::disk('public')->delete(Str::after($image, 'storage/'));
        }

        if ($added !== []) {
            $kept = array_values(array_diff($gallery, $added));
            DB::table('products')->where('id', $product->id)->update(['gallery' => $kept === [] ? null : json_encode($kept)]);
        }
    }

    private function path(int $index, string $source): string
    {
        return 'products/smartphone-visitors-'.($index + 1).'.'.pathinfo($source, PATHINFO_EXTENSION);
    }
};
