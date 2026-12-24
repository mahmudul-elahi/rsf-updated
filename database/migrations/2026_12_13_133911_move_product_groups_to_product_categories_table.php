<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** The fixed groups in their order on the products page. */
    private const array CATEGORIES = [
        'audio_guide' => 'מדריכים קוליים ומכשירי מולטימדיה',
        'smartphone' => 'הדרכה בסמארטפון של המבקר',
        'sound' => 'אוזניות ורמקולים',
    ];

    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->foreignId('product_category_id')->nullable()->after('category')->constrained()->nullOnDelete();
        });

        $position = 0;

        foreach (self::CATEGORIES as $key => $name) {
            $id = DB::table('product_categories')->insertGetId([
                'name' => $name,
                'sort_order' => ++$position,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('products')->where('category', $key)->update(['product_category_id' => $id]);
        }

        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn('category');
        });
    }

    /**
     * Categories added or renamed in the admin have no fixed group, so their products become ungrouped.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('category')->nullable()->after('heading');
        });

        foreach (self::CATEGORIES as $key => $name) {
            $id = DB::table('product_categories')->where('name', $name)->value('id');

            if ($id !== null) {
                DB::table('products')->where('product_category_id', $id)->update(['category' => $key]);
            }
        }

        Schema::table('products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('product_category_id');
        });

        DB::table('product_categories')->whereIn('name', self::CATEGORIES)->delete();
    }
};
