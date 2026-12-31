<?php

use App\Models\Setting;
use App\View\HomepageContent;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * A homepage saved in the admin keeps its own list of fields, so the new default has to be written there too.
     */
    public function up(): void
    {
        $setting = Setting::where('key', HomepageContent::SETTING_KEY)->first();
        $content = json_decode($setting->value ?? '', true);

        if ($setting === null || ! is_array($content)) {
            return;
        }

        $setting->update(['value' => json_encode(
            [...$content, 'contact_fields' => HomepageContent::from([])['contact_fields']],
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
        )]);
    }
};
