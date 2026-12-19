<?php

use App\Enums\ClientType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table): void {
            $table->foreignId('author_id')->nullable()->after('id')->constrained('team_members')->nullOnDelete();
        });

        Schema::table('clients', function (Blueprint $table): void {
            $table->string('type')->default(ClientType::CLIENT->value)->after('name');
        });

        Schema::table('projects', function (Blueprint $table): void {
            $table->boolean('is_featured')->default(false)->after('client_website');
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('author_id');
        });

        Schema::table('clients', function (Blueprint $table): void {
            $table->dropColumn('type');
        });

        Schema::table('projects', function (Blueprint $table): void {
            $table->dropColumn('is_featured');
        });
    }
};
