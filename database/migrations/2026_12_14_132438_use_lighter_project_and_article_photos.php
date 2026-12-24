<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /** Heavy photos that have a lighter WebP copy with the same name beside them. */
    private const array PHOTOS = [
        'projects' => [
            'projects/7FbWPmyXfSoSjqLe3Xx5lUkFEvkhMTIgkHixVhRm.png',
            'projects/vR9yQQudMzd3WE1jhmMBKRj7wFRKHhqrt1HWb8Tp.png',
            'projects/U9MefxzU72ouHnXVzcyIIGNUL78oTH2726dNSEK1.png',
            'projects/54K5Zs56R8r78pQRZd3aIRRYD2bumEEynkge48Tv.png',
            'projects/5D4IcEm2VkOuCuXrjMPShGG7oF8vH70h7CuuT8lm.png',
            'projects/s5drC2jRhszmmhUhfSRGxY1Yasab4GjcMXGNLKBm.png',
            'projects/1kuIPGbLIvzYWHvU5d7lGPzby37KRJiDdBH4sAeA.png',
            'projects/DNblLRACAXsujcEToMZhOk4DWKQNbgLSGbwPh78I.png',
            'projects/gM8yRhEPdIz82KwhCdwPzMR113t0RmIdo4ooI3jb.jpg',
            'projects/lVQ2j5MFpkNqXUu7iAy7nwc3VFcT0JiQysiTw1ID.jpg',
            'projects/hzC5BWmG9KEF1PxGYbFWU8ZB36kGkeAzgX6eyyXQ.jpg',
        ],
        'blogs' => [
            'blogs/mu1lZpdT7uNAoGoQwcSGqMSph0c30WEE8HPut4bb.png',
            'blogs/b2jKQrx38g6LhuLi41wnLKUHBGgVoKtUPFmCMbHo.png',
        ],
    ];

    /**
     * The heavy originals stay on the disk, so addresses already shared or indexed keep working.
     */
    public function up(): void
    {
        foreach (self::PHOTOS as $table => $photos) {
            foreach ($photos as $photo) {
                if (is_file(public_path('storage/'.$this->lighter($photo)))) {
                    $this->replace($table, $photo, $this->lighter($photo));
                }
            }
        }
    }

    public function down(): void
    {
        foreach (self::PHOTOS as $table => $photos) {
            foreach ($photos as $photo) {
                $this->replace($table, $this->lighter($photo), $photo);
            }
        }
    }

    private function lighter(string $photo): string
    {
        return Str::beforeLast($photo, '.').'.webp';
    }

    private function replace(string $table, string $from, string $to): void
    {
        DB::table($table)->where('image', 'storage/'.$from)->update(['image' => 'storage/'.$to]);
    }
};
