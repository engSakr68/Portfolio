<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioCv extends Model
{
    protected $fillable = ['disk', 'path', 'original_name', 'size'];

    protected $hidden = ['disk', 'path'];

    public function existsOnDisk(): bool
    {
        return Storage::disk($this->disk)->exists($this->path);
    }

    /**
     * The name visitors get, such as "Mohamed_Saber_CV.pdf", whatever the uploaded file was called.
     */
    public function downloadName(): string
    {
        return Str::of(config('portfolio.profile.name'))->ascii()->squish()->replace(' ', '_')->append('_CV.pdf')->toString();
    }

    /**
     * The file's size, such as "340 KB". Laravel's Number::fileSize() needs PHP's intl
     * extension, which not every server has.
     */
    public function readableSize(): string
    {
        return $this->size < 1024 * 1024
            ? max(1, (int) round($this->size / 1024)).' KB'
            : round($this->size / 1024 / 1024, 1).' MB';
    }
}
