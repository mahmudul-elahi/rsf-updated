<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array TYPES_BY_SLUG = [
        'אודות' => 'AboutPage',
        'שאלות-ותשובות' => 'FAQPage',
        'השכרת-מערכות' => 'Service',
        'הדרכה-קולית' => 'Service',
        'פתרונות-הדרכה-קולית-לאתרי-מורשת' => 'Service',
        'תרגום-סימולטני-באמצעות-ai-לכנסים-ואירועים' => 'Service',
    ];

    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->string('image')->nullable()->after('content');
            $table->string('schema_type')->default('WebPage')->after('meta_description');
        });

        foreach (self::TYPES_BY_SLUG as $slug => $type) {
            DB::table('pages')->where('slug', $slug)->update(['schema_type' => $type]);
        }
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table): void {
            $table->dropColumn(['image', 'schema_type']);
        });
    }
};
