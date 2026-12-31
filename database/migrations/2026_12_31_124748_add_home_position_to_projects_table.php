<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** The order RSF asked for on the homepage. */
    private const array POSITIONS = [
        'פרויקט-נגישות-מרכז-המבקרים-נמל-קיסריה' => 1,
        'סיור-קולי-בקריית-המוזיאונים-פתח-תקווה' => 2,
    ];

    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->unsignedTinyInteger('home_position')->nullable()->after('is_featured');
        });

        foreach (self::POSITIONS as $slug => $position) {
            DB::table('projects')->where('slug', $slug)->update(['home_position' => $position]);
        }
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->dropColumn('home_position');
        });
    }
};
