<?php

namespace App\Actions\Backend;

use Illuminate\Http\UploadedFile;
use Illuminate\Image\ImageException;
use Illuminate\Support\Facades\Image;

/**
 * Saves an uploaded image on the public disk, made smaller for the website when possible.
 */
class StoreUploadedImage
{
    public const MAX_SIDE = 1600;

    public const QUALITY = 80;

    private const MAX_PIXELS = 50_000_000;

    private const MEMORY_LIMIT = '512M';

    /**
     * @param  int  $maxSide  The longest side the saved image may have, in pixels
     * @return string|false The path on the public disk
     */
    public function handle(UploadedFile $file, string $directory, string $format = 'webp', int $maxSide = self::MAX_SIDE): string|false
    {
        $size = $this->photoSize($file);

        if ($size === null) {
            return $file->store($directory, 'public');
        }

        $this->allowEnoughMemory();

        try {
            $image = Image::fromUpload($file)
                ->scale($maxSide, $maxSide)
                ->orient()
                ->optimize($format, self::QUALITY);

            $isSmaller = strlen($image->toBytes()) < $file->getSize();
        } catch (ImageException $exception) {
            report($exception);

            return $file->store($directory, 'public');
        }

        return $isSmaller || max($size) > $maxSide
            ? $image->store($directory, 'public')
            : $file->store($directory, 'public');
    }

    /**
     * Null for files that must stay as they are: drawings, icons, animations, and images too large to open safely.
     *
     * @return array{0: int, 1: int}|null
     */
    private function photoSize(UploadedFile $file): ?array
    {
        $size = @getimagesize($file->getPathname());

        if (! $size || ! in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return null;
        }

        $isAnimated = $size[2] === IMAGETYPE_WEBP
            && str_contains((string) file_get_contents($file->getPathname(), length: 64), 'ANIM');

        return $isAnimated || $size[0] * $size[1] > self::MAX_PIXELS ? null : [$size[0], $size[1]];
    }

    private function allowEnoughMemory(): void
    {
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        if ($limit > 0 && $limit < ini_parse_quantity(self::MEMORY_LIMIT)) {
            ini_set('memory_limit', self::MEMORY_LIMIT);
        }
    }
}
