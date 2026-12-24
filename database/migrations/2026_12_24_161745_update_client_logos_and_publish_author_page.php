<?php

use App\Models\Client;
use App\Models\TeamMember;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Clients RSF asked to take off the site. The first one gives its place to the new client. */
    private const array REMOVED_CLIENTS = [
        'מרכז המבקרים נמל קיסריה',
        'בית ויצמן',
        'מוזיאון לאמנות יהודית ע"ש וולפסון',
    ];

    private const string NEW_CLIENT = 'החברה לפיתוח קיסריה אדמונד בנימין דה רוטשילד';

    private const string NEW_CLIENT_LOGO = 'storage/clients/caesarea-development.webp';

    private const string AUTHOR_SLUG = 'אודי-לנדאו';

    private const string AUTHOR_ROLE = 'בעלים, RSF Israel AV';

    private const string AUTHOR_SUMMARY = 'בעלי חברת RSF Israel AV. כותב באתר על הדרכה קולית, מולטימדיה, נגישות ותרגום סימולטני למוזיאונים, לאתרי תיירות ולמרכזי מבקרים.';

    public function up(): void
    {
        $this->updateClients();
        $this->publishAuthor();
        $this->useMainAddress();
    }

    private function updateClients(): void
    {
        if (Client::doesntExist()) {
            return;
        }

        $place = Client::where('name', self::REMOVED_CLIENTS[0])->value('sort_order') ?? Client::max('sort_order') + 1;

        Client::firstOrCreate(['name' => self::NEW_CLIENT], ['logo' => self::NEW_CLIENT_LOGO, 'sort_order' => $place]);

        // One by one, so each logo file is deleted with its client
        Client::whereIn('name', self::REMOVED_CLIENTS)->get()->each(fn (Client $client) => $client->delete());
    }

    /**
     * Shows the owner's author page, which was waiting for a role and a summary. Texts already written in the admin stay.
     */
    private function publishAuthor(): void
    {
        $author = TeamMember::where('slug', self::AUTHOR_SLUG)->first();

        $author?->update([
            'role' => $author->role ?: self::AUTHOR_ROLE,
            'summary' => $author->summary ?: self::AUTHOR_SUMMARY,
            'has_profile' => true,
            'is_published' => true,
        ]);
    }

    /**
     * Links typed into articles and pages without "www" go straight to the site's main address instead of through a redirect.
     */
    private function useMainAddress(): void
    {
        foreach (['pages' => 'content', 'blogs' => 'description'] as $table => $column) {
            DB::table($table)->where($column, 'like', '%://rsf-israel.com%')->get(['id', $column])
                ->each(fn (object $row) => DB::table($table)->where('id', $row->id)->update([
                    $column => preg_replace('~https?://rsf-israel\.com~', 'https://www.rsf-israel.com', $row->{$column}),
                ]));
        }
    }
};
