<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * A contact line with a missing word that was saved as a heading, and empty SEO labels that
     * were pasted at the end of an article. Each pair is [old, new].
     */
    private const array CORRECTIONS = [
        ['<h2>מוזמנים ליצור איתנו לפרטים נוספים.</h2>', '<p>מוזמנים ליצור איתנו קשר לפרטים נוספים.</p>'],
        ['<p><strong>Meta Title:</strong><br>&nbsp;</p><p><strong>Meta Description:</strong><br>&nbsp;</p><p><strong>מילת מפתח מרכזית:</strong>.</p>', ''],
    ];

    public function up(): void
    {
        foreach (self::CORRECTIONS as [$old, $new]) {
            foreach (DB::table('blogs')->where('description', 'like', '%'.$old.'%')->get(['id', 'description']) as $blog) {
                DB::table('blogs')->where('id', $blog->id)->update(['description' => str_replace($old, $new, $blog->description)]);
            }
        }
    }

    /**
     * The removed labels were empty, so only the contact line can and needs to be restored.
     */
    public function down(): void
    {
        [$old, $new] = self::CORRECTIONS[0];

        foreach (DB::table('blogs')->where('description', 'like', '%'.$new.'%')->get(['id', 'description']) as $blog) {
            DB::table('blogs')->where('id', $blog->id)->update(['description' => str_replace($new, $old, $blog->description)]);
        }
    }
};
