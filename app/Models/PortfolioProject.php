<?php

namespace App\Models;

use App\Models\Concerns\ManagedInAdmin;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class PortfolioProject extends Model
{
    use ManagedInAdmin;

    /**
     * @var list<string>
     */
    public const PLATFORMS = ['Android', 'iOS', 'iPad', 'Web'];

    /**
     * The links a project can have, in the order the site shows them.
     *
     * @var list<string>
     */
    public const LINKS = ['Google Play', 'App Store', 'Website'];

    /**
     * A project card has room for this many screenshots.
     */
    public const MAX_SCREENSHOTS = 3;

    protected $attributes = [
        'screenshot_shape' => 'phone',
        'is_featured' => false,
        'is_published' => true,
    ];

    protected $fillable = [
        'slug',
        'name',
        'label',
        'native_name',
        'glyph',
        'color',
        'icon',
        'screenshots',
        'screenshot_shape',
        'company',
        'role',
        'category',
        'platforms',
        'technologies',
        'summary',
        'links',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'screenshots' => 'array',
            'platforms' => 'array',
            'technologies' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    /**
     * MySQL stores JSON keys in an order of its own, so the site's order is put back here.
     *
     * @return Attribute<array<string, string>, array<string, string>>
     */
    protected function links(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): array => collect(json_decode($value ?? '[]', true))
                ->sortBy(fn (string $url, string $name): int|false => array_search($name, self::LINKS, true))
                ->all(),
            set: fn (?array $value): string => json_encode($value ?? [], JSON_THROW_ON_ERROR),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPortfolioArray(): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'label' => $this->label,
            'native_name' => $this->native_name,
            'glyph' => $this->glyph,
            'color' => $this->color,
            'icon' => $this->icon,
            'screenshots' => $this->screenshots ?? [],
            'screenshot_shape' => $this->screenshot_shape ?: 'phone',
            'company' => $this->company,
            'role' => $this->role,
            'category' => $this->category,
            'platforms' => $this->platforms ?? [],
            'technologies' => $this->technologies ?? [],
            'summary' => $this->summary,
            'links' => $this->links,
            'is_featured' => $this->is_featured,
        ];
    }
}
