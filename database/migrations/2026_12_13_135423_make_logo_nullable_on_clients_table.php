<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * A client without a logo is shown by name.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table): void {
            $table->string('logo')->nullable()->change();
        });
    }

    /**
     * Clients without a logo cannot be shown by the earlier version, so they are removed.
     */
    public function down(): void
    {
        DB::table('clients')->whereNull('logo')->delete();

        Schema::table('clients', function (Blueprint $table): void {
            $table->string('logo')->nullable(false)->change();
        });
    }
};
