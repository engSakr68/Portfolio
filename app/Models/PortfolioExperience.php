<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioExperience extends Model
{
    protected $fillable = [
        'period',
        'role',
        'company',
        'logo',
        'initials',
        'context',
        'highlights',
        'tags',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'tags' => 'array',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toPortfolioArray(): array
    {
        return [
            'period' => $this->period,
            'role' => $this->role,
            'company' => $this->company,
            'logo' => $this->logo,
            'initials' => $this->initials,
            'context' => $this->context,
            'highlights' => $this->highlights ?? [],
            'tags' => $this->tags ?? [],
        ];
    }
}
