<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ReadsLists;
use App\Models\PortfolioExperience;
use App\Rules\UploadableImage;
use App\Services\AdminOtp;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;

class SaveExperienceRequest extends FormRequest
{
    use ReadsLists;

    public function authorize(AdminOtp $otp): bool
    {
        return $otp->isAdminEmail((string) $this->user()?->email);
    }

    /**
     * @return array<string, array<int, ValidationRule|In|string>>
     */
    public function rules(): array
    {
        $dateIsNeeded = $this->keepsPeriod() ? 'nullable' : 'required';

        return [
            'company' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:120'],
            'employment_type' => ['nullable', 'string', Rule::in(PortfolioExperience::EMPLOYMENT_TYPES)],
            'started_on' => [$dateIsNeeded, 'date_format:Y-m'],
            'is_current' => ['boolean'],
            'ended_on' => ['exclude_if:is_current,1', $dateIsNeeded, 'date_format:Y-m', 'after_or_equal:started_on'],
            'location' => ['nullable', 'string', 'max:80'],
            'context' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'highlights' => ['nullable', 'string', 'max:4000'],
            'tags' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'string', 'max:255', 'url:https'],
            'initials' => ['nullable', 'string', 'max:4'],
            'logo' => ['nullable', 'bail', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', new UploadableImage],
            'logo_url' => ['nullable', 'string', 'max:255', 'url:https'],
            'remove_logo' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'started_on.date_format' => 'Choose a month, or type it as 2023-03.',
            'ended_on.date_format' => 'Choose a month, or type it as 2023-03.',
            'ended_on.required' => 'Add an end date, or tick “I work here now”.',
            'ended_on.after_or_equal' => 'The end date can’t be before the start date.',
            'website.url' => 'Use a full address, starting with https://.',
            'logo_url.url' => 'Use a full image address, starting with https://.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'role' => 'job title',
            'started_on' => 'start date',
            'ended_on' => 'end date',
            'tags' => 'technologies',
        ];
    }

    /**
     * The job's text, dates and settings, ready to save. The logo is handled apart.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return [
            ...$this->dates(),
            'company' => $this->validated('company'),
            'role' => $this->validated('role'),
            'employment_type' => $this->validated('employment_type'),
            'location' => $this->validated('location'),
            'context' => $this->validated('context'),
            'description' => $this->validated('description'),
            'highlights' => $this->lineList($this->validated('highlights')),
            'tags' => $this->commaList($this->validated('tags')),
            'website' => $this->validated('website'),
            'initials' => $this->validated('initials') ?? $this->initialsOf($this->validated('company')),
            'is_published' => $this->boolean('is_published'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function dates(): array
    {
        if ($this->keepsPeriod()) {
            return [];
        }

        $start = Carbon::createFromFormat('!Y-m', $this->validated('started_on'));
        $end = $this->boolean('is_current') ? null : Carbon::createFromFormat('!Y-m', $this->validated('ended_on'));

        return [
            'started_on' => $start,
            'ended_on' => $end,
            'is_current' => $this->boolean('is_current'),
            'period' => PortfolioExperience::formatPeriod($start, $end),
        ];
    }

    /**
     * Whether a job without known months is being saved with its dates still blank.
     */
    private function keepsPeriod(): bool
    {
        $experience = $this->route('experience');

        return $experience instanceof PortfolioExperience
            && $experience->hasOnlyPeriod()
            && ! $this->filled('started_on')
            && ! $this->filled('ended_on')
            && ! $this->boolean('is_current');
    }

    private function initialsOf(string $company): string
    {
        return Str::of($company)->ucsplit()->flatMap(fn (string $part): array => preg_split('/\s+/u', trim($part)) ?: [])
            ->filter()->take(2)->map(fn (string $word): string => Str::upper(Str::substr($word, 0, 1)))->join('');
    }
}
