<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * An article without a publish date is a draft, and one with a future date waits until then.
     * Articles already on the site keep showing, dated from when they were added.
     */
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table): void {
            $table->timestamp('published_at')->nullable()->after('slug')->index();
        });

        DB::table('blogs')->update(['published_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table): void {
            $table->dropColumn('published_at');
        });
    }
};
