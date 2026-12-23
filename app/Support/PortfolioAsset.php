<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class PortfolioAsset
{
    /**
     * Marks a stored path as an upload. Every other path is a file that ships with the site.
     */
    public const UPLOAD_PREFIX = 'storage/';

    /**
     * Holds every uploaded image. The CV is private and goes to the default disk.
     */
    public const UPLOAD_DISK = 'public';

    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (self::isRemote($path) || str_starts_with($path, '/')) {
            return $path;
        }

        if (str_starts_with($path, self::UPLOAD_PREFIX)) {
            return Storage::disk(self::UPLOAD_DISK)->url(substr($path, strlen(self::UPLOAD_PREFIX)));
        }

        return asset($path);
    }

    public static function isRemote(?string $path): bool
    {
        return $path !== null && (str_starts_with($path, 'https://') || str_starts_with($path, 'http://'));
    }
}
