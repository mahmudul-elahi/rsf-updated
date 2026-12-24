<?php

namespace App\Actions\Backend;

use Illuminate\Http\UploadedFile;
use Illuminate\Image\ImageException;
use Illuminate\Support\Facades\Image;
use RuntimeException;

/**
 * Saves an uploaded image on the public disk, made smaller for the website when possible.
 */
class StoreUploadedImage
{
    public const MAX_SIDE = 1600;

    public const QUALITY = 80;

    private const int MAX_PIXELS = 50_000_000;

    private const string MEMORY_LIMIT = '512M';

    /**
     * @param  int<1, max>  $maxSide  The longest side the saved image may have, in pixels
     * @return string The path on the public disk
     *
     * @throws RuntimeException When the disk refuses the file
     */
    public function handle(UploadedFile $file, string $directory, string $format = 'webp', int $maxSide = self::MAX_SIDE): string
    {
        $size = $this->photoSize($file);

        if ($size === null) {
            return $this->stored($file->store($directory, 'public'));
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

            return $this->stored($file->store($directory, 'public'));
        }

        return $this->stored($isSmaller || max($size) > $maxSide
            ? $image->store($directory, 'public')
            : $file->store($directory, 'public'));
    }

    /**
     * Laravel's store() answers false instead of throwing when the disk cannot write the file.
     */
    private function stored(string|false $path): string
    {
        return $path !== false ? $path : throw new RuntimeException('The uploaded image could not be saved.');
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
        $limit = ini_parse_quantity(ini_get('memory_limit'));

        if ($limit > 0 && $limit < ini_parse_quantity(self::MEMORY_LIMIT)) {
            ini_set('memory_limit', self::MEMORY_LIMIT);
        }
    }
}
