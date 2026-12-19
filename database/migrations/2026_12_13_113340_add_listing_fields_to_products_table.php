<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('category')->nullable()->after('heading');
            $table->string('summary')->nullable()->after('category');
            $table->json('gallery')->nullable()->after('description');
            $table->json('faq')->nullable()->after('gallery');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['category', 'summary', 'gallery', 'faq']);
        });
    }
};
