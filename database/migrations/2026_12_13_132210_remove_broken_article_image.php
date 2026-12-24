<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** A temporary browser address that was pasted into the editor and never loads for visitors. */
    private const string BROKEN_IMAGE = '<figure class="image image-style-side"><img src="blob:https://claude.ai/e6802b36-512e-4fb8-8ad2-7e7a1b5372be" alt="blog_2products.jpg"></figure>';

    private const string NEXT_HEADING = '<h2>איך בוחרים אוזניות חד פעמיות?</h2>';

    public function up(): void
    {
        $this->replace(self::BROKEN_IMAGE.self::NEXT_HEADING, self::NEXT_HEADING);
    }

    public function down(): void
    {
        $this->replace(self::NEXT_HEADING, self::BROKEN_IMAGE.self::NEXT_HEADING);
    }

    private function replace(string $from, string $to): void
    {
        $article = DB::table('blogs')
            ->where('slug', 'אוזניות-חד-פעמיות-לכנסים-מוזיאונים-ובתי-חולים-למה-הן-הפכו-לסטנדרט-באירועים')
            ->first(['id', 'description']);

        if ($article) {
            DB::table('blogs')->where('id', $article->id)->update(['description' => str_replace($from, $to, $article->description)]);
        }
    }
};
