<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\LaravelPasskeys\Support\Config;

return new class extends Migration
{
    public function up(): void
    {
        $authenticatableClass = Config::getAuthenticatableModel();

        Schema::create('passkeys', function (Blueprint $table) use ($authenticatableClass): void {
            $table->id();

            // The users table is MyISAM on the shared host, which has no foreign keys:
            // User::deleting() removes a user's passkeys instead.
            $table->foreignIdFor($authenticatableClass, 'authenticatable_id')->index();

            $table->text('name');
            $table->text('credential_id');
            $table->json('data');

            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
        });
    }
};
