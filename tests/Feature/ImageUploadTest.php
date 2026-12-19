<?php

use App\Actions\Backend\StoreUploadedImage;
use App\Models\Client;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

/**
 * A detailed picture, because a plain one is already tiny before it is optimized.
 */
function detailedPhoto(string $name, int $width, int $height): UploadedFile
{
    $canvas = imagecreatetruecolor(intdiv($width, 8), intdiv($height, 8));

    mt_srand(1);

    for ($x = 0; $x < imagesx($canvas); $x++) {
        for ($y = 0; $y < imagesy($canvas); $y++) {
            imagesetpixel($canvas, $x, $y, mt_rand(0, 0xFFFFFF));
        }
    }

    $path = tempnam(sys_get_temp_dir(), 'photo');
    $photo = imagescale($canvas, $width, $height);
    str_ends_with($name, '.png') ? imagepng($photo, $path) : imagejpeg($photo, $path, 100);

    return new UploadedFile($path, $name, test: true);
}

it('saves a large photo as a smaller webp image without changing its shape', function (): void {
    $photo = detailedPhoto('photo.png', 2000, 1000);

    $path = (new StoreUploadedImage)->handle($photo, 'products');

    publicDisk()->assertExists($path);
    [$width, $height, $type] = getimagesize(publicDisk()->path($path));

    expect([$width, $height, $type])->toBe([1600, 800, IMAGETYPE_WEBP])
        ->and($path)->toStartWith('products/')->toEndWith('.webp')
        ->and(publicDisk()->size($path))->toBeLessThan($photo->getSize());
});

it('does not enlarge a small photo', function (): void {
    $path = (new StoreUploadedImage)->handle(detailedPhoto('photo.jpg', 400, 320), 'blogs');

    [$width, $height] = getimagesize(publicDisk()->path($path));

    expect([$width, $height])->toBe([400, 320]);
});

it('keeps files that should not be converted as they are', function (UploadedFile $file): void {
    $contents = $file->getContent();

    $path = (new StoreUploadedImage)->handle($file, 'clients');

    expect(publicDisk()->get($path))->toBe($contents);
})->with([
    'gif that may be animated' => fn () => UploadedFile::fake()->image('logo.gif', 50, 50),
    'animated webp' => fn () => UploadedFile::fake()->createWithContent('logo.webp', 'RIFF'.pack('V', 36).'WEBPVP8X'.pack('V', 10)."\x02\0\0\0\x31\0\0\x31\0\0".'ANIM'.pack('V', 6)."\0\0\0\0\0\0"),
    'svg drawing' => fn () => UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>'),
    'damaged photo' => fn () => UploadedFile::fake()->createWithContent('photo.png', substr(UploadedFile::fake()->image('photo.png', 50, 50)->getContent(), 0, 40)),
]);

it('optimizes an image uploaded in the admin', function (): void {
    $this->actingAs(admin())
        ->post(route('clients.store'), ['name' => 'מוזיאון', 'logo' => detailedPhoto('logo.png', 800, 400)])
        ->assertSessionHasNoErrors();

    $logo = Client::sole()->logo;

    expect($logo)->toEndWith('.webp');
    publicDisk()->assertExists(str_replace('storage/', '', $logo));
});

it('saves the sharing image as jpg and leaves the browser icon unchanged', function (): void {
    $this->actingAs(admin())
        ->put(route('settings.update'), [
            'og_image' => detailedPhoto('share.png', 1200, 630),
            'site_favicon' => detailedPhoto('icon.png', 64, 64),
        ])
        ->assertSessionHasNoErrors();

    expect(Setting::where('key', 'og_image')->value('value'))->toEndWith('.jpg')
        ->and(Setting::where('key', 'site_favicon')->value('value'))->toEndWith('.png');
});

it('accepts phone photos of up to 10 MB', function (int $kilobytes, bool $isAccepted): void {
    $response = $this->actingAs(admin())->post(route('clients.store'), [
        'name' => 'מוזיאון',
        'logo' => UploadedFile::fake()->image('photo.jpg', 50, 50)->size($kilobytes),
    ]);

    $isAccepted ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('logo');
    expect(Client::count())->toBe($isAccepted ? 1 : 0);
})->with([
    'at the limit' => [10240, true],
    'over the limit' => [10241, false],
]);
