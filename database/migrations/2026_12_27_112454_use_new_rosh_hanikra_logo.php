<?php

use App\Models\Client;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const string CLIENT = 'ראש הנקרה';

    private const string LOGO = 'storage/clients/rosh-hanikra-tourism.webp';

    /**
     * Shows the logo RSF sent instead of the older "מועדון" one. The old file stays on the disk in case it is wanted again.
     */
    public function up(): void
    {
        Client::where('name', self::CLIENT)->first()?->update(['logo' => self::LOGO]);
    }
};
