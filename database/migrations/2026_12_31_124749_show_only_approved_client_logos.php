<?php

use App\Models\Client;
use App\Models\Setting;
use App\View\SiteSettings;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** Petah Tikva refused; Bank of Israel, the Nature and Parks Authority and the Ministry of Defense have not approved yet. */
    private const array NOT_APPROVED = [
        'קריית המוזיאונים פתח תקווה',
        'מרכז המבקרים של בנק ישראל',
        'גן לאומי מצדה',
        'מוזיאון אסירי המחתרות בעכו',
    ];

    /**
     * Removes the logos that are not approved, then turns the logos section on for the others.
     */
    public function up(): void
    {
        if (Client::doesntExist()) {
            return;
        }

        // One by one, so each logo file is deleted with its client
        Client::whereIn('name', self::NOT_APPROVED)->get()->each(fn (Client $client) => $client->delete());

        Setting::updateOrCreate(['key' => SiteSettings::CLIENT_LOGOS_SETTING], ['value' => '1']);
    }
};
