<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioProject extends Model
{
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
        'summary',
        'links',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'screenshots' => 'array',
            'platforms' => 'array',
            'links' => 'array',
        ];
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
            'summary' => $this->summary,
            'links' => $this->links ?? [],
        ];
    }
}
