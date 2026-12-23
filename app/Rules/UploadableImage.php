<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * Accepts only images the server can open safely: small enough to fit in
 * memory once unpacked, and not damaged. Use it after "bail" and "mimes".
 */
class UploadableImage implements ValidationRule
{
    /**
     * Longest side, in pixels. A 12-megapixel phone photo fits.
     */
    private const MAX_SIDE = 4500;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $size = $value instanceof UploadedFile ? @getimagesize($value->getRealPath()) : false;

        if ($size === false) {
            $fail('This image can’t be opened. Try saving it again as a JPEG or PNG.');

            return;
        }

        if (max($size[0], $size[1]) > self::MAX_SIDE) {
            $fail('This image is too large. Each side can be up to '.self::MAX_SIDE.' pixels.');

            return;
        }

        if (@imagecreatefromstring($value->getContent()) === false) {
            $fail('This image can’t be opened. Try saving it again as a JPEG or PNG.');
        }
    }
}
