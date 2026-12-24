<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Uploaded photos that have a lighter WebP copy with the same name beside them, by table and column.
     * A gallery column holds a list of photos.
     */
    private const array PHOTOS = [
        'projects' => [
            'image' => [
                'projects/6JLAX7YBVV1FKXiJ7hf5JkvSes2E4zYkqPU6yxbh.png',
                'projects/FfMMYXSR4v4IaD51yh0dqKZRRJiCBDeFFiCMKn3j.png',
                'projects/OIB6GRqNuPi25WepMfn4HkRUYUjz47DyFNf5SUUw.jpg',
                'projects/tx9nDTKl6JWObRnkWLnpOU02XdeyzugsrTgi3Is8.jpg',
                'projects/GLO9zZt9FFS9YlzlSWPiGOSFwdnnoPiJ4cFXQthM.jpg',
                'projects/XL6RFboRy0GEqi3j3OXiOoxHKtEwJxRzl9rtcAPW.jpg',
                'projects/Y704sOlfAXqA2Xdogb7wb8ddaEcjRRSKvnElYCXD.jpg',
            ],
        ],
        'products' => [
            'image' => [
                'products/4eeUSxenFRaiIv3W0279qogS5UQvuQJ0A0eJSkzz.png',
                'products/PXbwm9BA379AoAniNGUgvDMH4WC4i19sB12WaqRM.png',
                'products/ZKJafKpWIWz1U1uZHimMpMINqLKKNMKKeYIyl1qa.png',
                'products/fTDjEMFU3JRmJ2BaChtkyRqQdf8Fc3bntJ5iP8BY.png',
                'products/ZqMEXnViC9jBmCpiYTboN0LzHCIiUq1XDqrzpKCs.png',
                'products/voHmPiGj1Jsq9MRvR7JctB3CfCft1KpqvnyoUNIg.jpg',
                'products/vGKFpS6v9PALxNW97blGWPkYhGCBiFcFotiq8XDV.png',
            ],
            'gallery' => [
                'products/smartphone-visitors-1.jpg',
                'products/smartphone-visitors-2.jpg',
            ],
        ],
        'blogs' => [
            'image' => [
                'blogs/YoXz5x0iOZRQR8roisyMxy531z2YlSFtswKiCynJ.jpg',
                'blogs/LJR5IH764UFavQdlrwmCf8BYlZ9Z77DBA23t5xDe.jpg',
                'blogs/mdWNVzAlBJzh0PFoAiuRDJyEM3D1ntYWJSTdq4DC.jpg',
                'blogs/VpA16E1EZMUtco2sLW7JNUJW407ofOdfHm0IAwz9.jpg',
                'blogs/PE6d56Mmolt2ldvGLK8BTsF8nOmH2rB3otmrfzUn.jpg',
                'blogs/xfz7dye0Nxlwg1lPp55TkxqCbhAVwdz7dE3Uz55o.jpg',
                'blogs/K7UkORfqxgfj5QdR2a2F6nuLWqfv8PJyUj3d7SRa.jpg',
                'blogs/0A0Q0bhhYntKcbSA5oFqqXlyICu5xYQxDIs0IFr3.jpg',
                'blogs/4Lqpi0RmuKS3AcKHGYkPATXcDYoJa38vjJHhKsgN.jpg',
                'blogs/pEPdoOI9khhG4sJIVKb8h6j5ogtxzSdRFQiGrzfJ.jpg',
                'blogs/VrtLaoqNfJ0BwOZHgFtD66eGNNpTFgeRuYwsnCFz.jpg',
                'blogs/e8oC8Koc0qaAS945Uh1T16cMaOwZXdxssOyGYacK.jpg',
                'blogs/GaQHWWMvtuvjwF9rVbZODDfHie011X1ljHEDWHZK.jpg',
                'blogs/ePi7xM0aMfpyvMzGHXpcqsZ3GFpAPct8MFDR1ubi.png',
                'blogs/YLOwmkymamb02s6htCYkd27NCwsxtaPo2qfTZbgp.jpg',
                'blogs/zFCp9VnRwOpy8AaQwbgK29hKYJWys1KoRzSpif22.jpg',
                'blogs/HQAjZbG8B0MxtvemYxnGF5uD6fDH25c65VJTQAEW.jpg',
                'blogs/nC8QomPZ6TzeoEpdEShippMYOLxh3dNCS8l3LW0A.jpg',
                'blogs/0uykO1nsgQwitcq9dJTxRwpKOFObts2IzsDmwSUG.jpg',
                'blogs/CrjNQRuQhU6ch2Ur1aCLjbrVL1fnlO7gXZ7P6PU2.jpg',
                'blogs/7uuWNqKLNzyq8j2SkUiB4Lrs5EvajnBpPqbb1Pgd.jpg',
                'blogs/oV1KfztNutZkCNNkGWaJhaqRnQMIh95tbsU342J8.jpg',
                'blogs/im5QjBruDbpqD0FjLlPIMJkSYiayQfMkjxID2Tyn.jpg',
            ],
        ],
        'accessibilities' => [
            'image' => [
                'accessibilities/N9Lmolj8UaxcBVaZnBXQ4vSzKrjhflBNJCIpixhR.png',
                'accessibilities/N8l9ygxHAGok9cNYUckDN66JJRgvpxTA7lizQfYP.png',
                'accessibilities/tVVCViMUnaMTLXnWhBGQ0Qw2HzL3KtF1KzbrgWj0.png',
            ],
        ],
    ];

    /**
     * The originals stay on the disk, so addresses already shared or indexed keep working.
     */
    public function up(): void
    {
        foreach (self::PHOTOS as $table => $columns) {
            foreach ($columns as $column => $photos) {
                foreach ($photos as $photo) {
                    if (is_file(public_path('storage/'.$this->lighter($photo)))) {
                        $this->replace($table, $column, $photo, $this->lighter($photo));
                    }
                }
            }
        }
    }

    public function down(): void
    {
        foreach (self::PHOTOS as $table => $columns) {
            foreach ($columns as $column => $photos) {
                foreach ($photos as $photo) {
                    $this->replace($table, $column, $this->lighter($photo), $photo);
                }
            }
        }
    }

    private function lighter(string $photo): string
    {
        return Str::beforeLast($photo, '.').'.webp';
    }

    private function replace(string $table, string $column, string $from, string $to): void
    {
        [$from, $to] = ['storage/'.$from, 'storage/'.$to];

        if ($column !== 'gallery') {
            DB::table($table)->where($column, $from)->update([$column => $to]);

            return;
        }

        DB::table($table)->whereNotNull('gallery')->get(['id', 'gallery'])->each(function (object $row) use ($table, $from, $to): void {
            $gallery = json_decode($row->gallery, true) ?: [];

            if (in_array($from, $gallery, true)) {
                $gallery = array_map(fn (string $image): string => $image === $from ? $to : $image, $gallery);
                DB::table($table)->where('id', $row->id)->update(['gallery' => json_encode($gallery)]);
            }
        });
    }
};
