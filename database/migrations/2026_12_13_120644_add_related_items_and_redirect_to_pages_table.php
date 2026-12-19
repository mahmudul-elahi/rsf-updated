<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->json('related_items')->nullable()->after('faq');
            $table->boolean('show_contact')->default(false)->after('related_items');
            $table->string('redirect_to')->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn(['related_items', 'show_contact', 'redirect_to']);
        });
    }
};
