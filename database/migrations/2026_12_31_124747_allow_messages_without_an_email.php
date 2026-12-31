<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('emails', function (Blueprint $table): void {
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('emails')->whereNull('email')->update(['email' => '']);

        Schema::table('emails', function (Blueprint $table): void {
            $table->string('email')->nullable(false)->change();
        });
    }
};
