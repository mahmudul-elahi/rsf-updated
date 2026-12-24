<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table): void {
            $table->json('related_items')->nullable()->after('faq');
        });

        Schema::table('product_categories', function (Blueprint $table): void {
            $table->string('description', 500)->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table): void {
            $table->dropColumn('related_items');
        });

        Schema::table('product_categories', function (Blueprint $table): void {
            $table->dropColumn('description');
        });
    }
};
