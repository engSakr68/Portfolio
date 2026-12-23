<?php

namespace App\Services;

use App\Support\PortfolioAsset;
use GdImage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores the images uploaded in the admin.
 *
 * Every image is drawn again as WebP instead of being copied, which shrinks it
 * and drops everything else in the file, such as the place a photo was taken.
 */
class PortfolioUploads
{
    private const FOLDER = 'portfolio/';

    private const QUALITY = 82;

    /**
     * Store an image scaled down to fit inside the given size, keeping its proportions.
     */
    public function storeFitted(UploadedFile $file, int $maxWidth, int $maxHeight): string
    {
        $source = $this->open($file);
        [$width, $height] = [imagesx($source), imagesy($source)];
        $scale = min(1, $maxWidth / $width, $maxHeight / $height);

        return $this->store($this->redraw(
            $source, 0, 0, $width, $height, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)),
        ));
    }

    /**
     * Store a square cut from an image. Tall images are cut nearer the top, where faces are.
     */
    public function storeSquare(UploadedFile $file, int $size): string
    {
        $source = $this->open($file);
        [$width, $height] = [imagesx($source), imagesy($source)];
        $side = min($width, $height);

        return $this->store($this->redraw(
            $source, intdiv($width - $side, 2), intdiv($height - $side, 4), $side, $side, min($size, $side), min($size, $side),
        ));
    }

    /**
     * Whether a screenshot comes from a tablet or a wide screen rather than a phone.
     */
    public function isTabletShaped(UploadedFile $file): bool
    {
        $image = $this->open($file);

        return imagesx($image) / imagesy($image) > 0.65;
    }

    /**
     * Delete uploaded images. Images that ship with the site are left alone.
     */
    public function delete(?string ...$paths): void
    {
        $prefix = PortfolioAsset::UPLOAD_PREFIX.self::FOLDER;

        foreach ($paths as $path) {
            if ($path !== null && str_starts_with($path, $prefix)) {
                $this->disk()->delete(substr($path, strlen(PortfolioAsset::UPLOAD_PREFIX)));
            }
        }
    }

    private function open(UploadedFile $file): GdImage
    {
        $image = @imagecreatefromstring($file->getContent());

        if ($image === false) {
            throw new RuntimeException('The uploaded image could not be read.');
        }

        return $this->turnUpright($image, $file);
    }

    /**
     * Phones save photos sideways with a note saying which way is up. The note is lost, so apply it.
     */
    private function turnUpright(GdImage $image, UploadedFile $file): GdImage
    {
        $orientation = $file->getMimeType() === 'image/jpeg' && function_exists('exif_read_data')
            ? (@exif_read_data($file->getRealPath())['Orientation'] ?? 1)
            : 1;

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($image, $orientation === 4 ? IMG_FLIP_VERTICAL : IMG_FLIP_HORIZONTAL);
        }

        $degrees = match ($orientation) {
            3 => 180,
            5, 8 => 90,
            6, 7 => 270,
            default => 0,
        };

        return $degrees === 0 ? $image : imagerotate($image, $degrees, 0);
    }

    private function redraw(GdImage $source, int $x, int $y, int $width, int $height, int $newWidth, int $newHeight): GdImage
    {
        $image = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagecopyresampled($image, $source, 0, 0, $x, $y, $newWidth, $newHeight, $width, $height);

        return $image;
    }

    private function store(GdImage $image): string
    {
        ob_start();
        imagewebp($image, null, self::QUALITY);

        $path = self::FOLDER.Str::uuid().'.webp';

        if (! $this->disk()->put($path, (string) ob_get_clean())) {
            throw new RuntimeException('The uploaded image could not be saved.');
        }

        return PortfolioAsset::UPLOAD_PREFIX.$path;
    }

    private function disk(): Filesystem
    {
        return Storage::disk(PortfolioAsset::UPLOAD_DISK);
    }
}
