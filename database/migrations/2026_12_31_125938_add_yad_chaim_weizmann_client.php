<?php

use App\Models\Client;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const string CLIENT = 'יד חיים ויצמן';

    private const string LOGO = 'storage/clients/yad-chaim-weizmann.webp';

    /**
     * Adds the logo RSF sent, after the clients already shown.
     */
    public function up(): void
    {
        if (Client::doesntExist()) {
            return;
        }

        Client::firstOrCreate(['name' => self::CLIENT], ['logo' => self::LOGO, 'sort_order' => Client::max('sort_order') + 1]);
    }
};
