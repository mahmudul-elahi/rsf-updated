<?php

use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\TeamMember;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const array ARTICLE = [
        'slug' => 'אוזניות-חד-פעמיות-לעסקים-לארגונים-ולאירועים',
        'heading' => 'אוזניות חד פעמיות לעסקים, לארגונים ולאירועים',
        'image' => 'storage/blogs/6jr5iEk77fzV42FfIgseanVGx11tWLnHSLpuhssi.webp',
        'meta_title' => 'אוזניות חד פעמיות לעסקים, לארגונים ולאירועים',
        'meta_description' => 'אוזניות חד פעמיות לכנסים, להדרכות ולארגונים: קשת, כפתור וסיליקון, בחיבורי 3.5 מ״מ, Type-C ולייטנינג לפי הדגם. שירות מקומי מחברה ותיקה. צרו קשר.',
        'description' => '<p>תמיד יש מישהו שצריך לשמוע, ואין לו אוזניות.</p>'
            .'<p>לפעמים זה קורה פעם אחת, ובגדול: כנס, השתלמות או אירוע עם מאות משתתפים, וכולם צריכים לשמוע באותו רגע.</p>'
            .'<p>ויש עסקים וארגונים שצריכים אוזניות כל יום, כחלק מהעבודה השוטפת: מרכזי הדרכה, מכללות, כיתות מחשבים וקורסים ממושכים, וכל מקום שאנשים מתחלפים בו כל הזמן.</p>'
            .'<p><strong>לאירועים:</strong> אוזניות חד פעמיות שמוכנות ליום האירוע.</p>'
            .'<p><strong>לעסקים ולארגונים:</strong> אוזניות איכותיות וזמינות, באספקה קבועה לפי קצב הפעילות שלכם.</p>'
            .'<h2>סוגי אוזניות וחיבורים</h2>'
            .'<p>ניתן להזמין <a href="/headsets">אוזניות קשת, אוזניות כפתור או אוזניות סיליקון</a>, לשתי האוזניים או לאוזן אחת, בכמויות שונות, על פי הצורך והתקציב.</p>'
            .'<p>ניתן לספק את האוזניות עם חיבורים מסוגים שונים, בהתאם לדגם: מיני PL 3.5 מ"מ, USB Type-C ולייטנינג לאייפון.</p>'
            .'<h2>שירות מקומי, מחברה ותיקה</h2>'
            .'<p>לא צריך להזמין לבד מאתר בחו"ל ולקוות לטוב. RSF היא חברה ישראלית ותיקה, שפועלת משנת 2008. אצלנו אדם אחד מכיר אתכם, עוזר לבחור ומטפל בהזמנה מההתחלה ועד שהאוזניות אצלכם.</p>'
            .'<h2>רוצים הצעה שמתאימה לכם?</h2>'
            .'<p>צרו איתנו קשר וספרו לנו בקצרה למה דרושות האוזניות, לאיזה מכשיר הן מתחברות, ואם מדובר באירוע או בשימוש שוטף. ונמליץ על הדגם המתאים.</p>',
        'faq' => [
            [
                'question' => 'אילו סוגי אוזניות אפשר להזמין?',
                'answer' => 'אוזניות קשת, אוזניות כפתור או אוזניות סיליקון, לשתי האוזניים או לאוזן אחת, בכמויות שונות לפי הצורך והתקציב.',
            ],
            [
                'question' => 'לאילו מכשירים אפשר לחבר את האוזניות?',
                'answer' => 'זה תלוי בדגם. יש אוזניות עם חיבור מיני PL בקוטר 3.5 מ"מ, עם חיבור USB Type-C ועם חיבור לייטנינג לאייפון. כדאי לבדוק מראש לאיזה מכשיר מתחברים.',
            ],
            [
                'question' => 'האם אפשר לקבל אוזניות באופן קבוע?',
                'answer' => 'כן. מרכזי הדרכה, מכללות, כיתות מחשבים ועסקים שצריכים אוזניות בעבודה השוטפת יכולים לקבל אספקה קבועה לפי קצב הפעילות שלהם.',
            ],
        ],
        'published_at' => '2026-12-25 19:40:02',
        'created_at' => '2026-12-25 19:40:02',
    ];

    private const string AUTHOR = 'אודי-לנדאו';

    private const array KEYWORDS = [
        'RSF', 'RSF Israel', 'RSF-Israel', 'Israel', 'פתרונות שמע', 'אוזניות', 'אוזניות אישיות', 'מערכות הדרכה קוליות', 'תרגום סימולטני',
        'מערכות כנסים', 'השכרת ציוד שמע', 'audio solutions', 'headphones', 'earphones', 'headsets', 'tour guide systems',
        'simultaneous translation', 'conference systems',
    ];

    /**
     * RSF published this article only on the live site. A site that has the other articles, but not this one, gets it too.
     */
    public function up(): void
    {
        if (Blog::doesntExist() || Blog::where('slug', self::ARTICLE['slug'])->exists()) {
            return;
        }

        $article = Blog::forceCreate([
            ...self::ARTICLE,
            'author_id' => TeamMember::where('slug', self::AUTHOR)->value('id'),
            'related_items' => $this->relatedItems(),
        ]);

        $article->syncTags(self::KEYWORDS);
    }

    /**
     * @return array<int, string>
     */
    private function relatedItems(): array
    {
        return collect([
            'blog' => Blog::where('slug', 'אוזניות-חד-פעמיות-לכנסים-מוזיאונים-ובתי-חולים-למה-הן-הפכו-לסטנדרט-באירועים')->value('id'),
            'product' => Product::where('slug', 'אוזניות-twist')->value('id'),
            'page' => Page::where('slug', 'תרגום-סימולטני-באמצעות-ai-לכנסים-ואירועים')->value('id'),
        ])->filter()->map(fn (int $id, string $type): string => "{$type}:{$id}")->values()->all();
    }
};
