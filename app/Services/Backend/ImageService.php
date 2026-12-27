<?php

namespace App\Services\Backend;

use App\Actions\Backend\StoreUploadedImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Keeps the images of records on the public disk, addressed the way the database stores them: "storage/blogs/photo.webp".
 */
class ImageService
{
    private const string PUBLIC_PREFIX = 'storage/';

    public function __construct(private readonly StoreUploadedImage $storeUploadedImage) {}

    /**
     * @param  int<1, max>  $maxSide  The longest side the saved image may have, in pixels
     */
    public function store(UploadedFile $file, string $directory, string $format = 'webp', int $maxSide = StoreUploadedImage::MAX_SIDE): string
    {
        return self::PUBLIC_PREFIX.$this->storeUploadedImage->handle($file, $directory, $format, $maxSide);
    }

    /**
     * Saves the new image first, so the old one is only deleted once there is something to show instead.
     */
    public function replace(?string $oldImage, UploadedFile $file, string $directory): string
    {
        $newImage = $this->store($file, $directory);

        $this->delete($oldImage);

        return $newImage;
    }

    public function delete(?string $image): void
    {
        if (filled($image)) {
            Storage::disk('public')->delete(Str::after($image, self::PUBLIC_PREFIX));
        }
    }
}
