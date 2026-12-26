<?php

namespace App\Models;

use App\Models\Concerns\ManagedInAdmin;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class PortfolioExperience extends Model
{
    use ManagedInAdmin;

    /**
     * @var list<string>
     */
    public const EMPLOYMENT_TYPES = ['Full-time', 'Part-time', 'Contract', 'Freelance', 'Internship'];

    protected $attributes = [
        'is_current' => false,
        'is_published' => true,
    ];

    protected $fillable = [
        'period',
        'started_on',
        'ended_on',
        'is_current',
        'role',
        'employment_type',
        'company',
        'logo',
        'website',
        'initials',
        'location',
        'context',
        'description',
        'highlights',
        'tags',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'started_on' => 'date',
            'ended_on' => 'date',
            'is_current' => 'boolean',
            'highlights' => 'array',
            'tags' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Whether the job is dated only by its period, such as "2018", because its months aren't known.
     */
    public function hasOnlyPeriod(): bool
    {
        return $this->exists && $this->started_on === null;
    }

    /**
     * Write dates the way the page shows them, such as "Mar 2023 – Present".
     */
    public static function formatPeriod(CarbonInterface $start, ?CarbonInterface $end): string
    {
        return $start->format('M Y').' – '.($end?->format('M Y') ?? 'Present');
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
            'website' => $this->website,
            'initials' => $this->initials,
            'context' => collect([$this->employment_type, $this->location, $this->context])->filter()->join(' · '),
            'description' => $this->description,
            'highlights' => $this->highlights ?? [],
            'tags' => $this->tags ?? [],
        ];
    }
}
