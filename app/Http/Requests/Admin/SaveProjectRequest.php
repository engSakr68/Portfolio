<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ReadsLists;
use App\Models\PortfolioProject;
use App\Rules\UploadableImage;
use App\Services\AdminOtp;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;
use Illuminate\Validation\Validator;

class SaveProjectRequest extends FormRequest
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
        $image = ['bail', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', new UploadableImage];

        return [
            'name' => ['required', 'string', 'max:120'],
            'label' => ['nullable', 'string', 'max:40'],
            'native_name' => ['nullable', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:1000'],
            'category' => ['nullable', 'string', 'max:80'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'role' => ['nullable', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:80'],
            'platforms' => ['nullable', 'array'],
            'platforms.*' => ['string', Rule::in(PortfolioProject::PLATFORMS)],
            'color' => ['nullable', 'string', 'regex:/^#[0-9a-f]{6}$/i'],
            'google_play' => ['nullable', 'string', 'max:500', 'url:https', 'starts_with:https://play.google.com/store/apps/'],
            'app_store' => ['nullable', 'string', 'max:500', 'url:https', 'starts_with:https://apps.apple.com/'],
            'website' => ['nullable', 'string', 'max:500', 'url:https'],
            'icon' => ['nullable', ...$image],
            'remove_icon' => ['boolean'],
            'screenshots' => ['nullable', 'array', 'max:'.PortfolioProject::MAX_SCREENSHOTS],
            'screenshots.*' => $image,
            'remove_screenshots' => ['nullable', 'array'],
            'remove_screenshots.*' => ['string', Rule::in($this->project()?->screenshots ?? [])],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['screenshots', 'screenshots.*', 'remove_screenshots.*'])) {
                    return;
                }

                $total = count($this->keptScreenshots()) + count($this->file('screenshots', []));

                if ($total > PortfolioProject::MAX_SCREENSHOTS) {
                    $validator->errors()->add('screenshots', 'A project can have up to '.PortfolioProject::MAX_SCREENSHOTS.' screenshots. Remove some first.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'google_play.starts_with' => 'Use the app’s Google Play address, starting with https://play.google.com/store/apps/.',
            'app_store.starts_with' => 'Use the app’s App Store address, starting with https://apps.apple.com/.',
            'website.url' => 'Use a full website address, starting with https://.',
            'color.regex' => 'Pick a color, or type one such as #2456e6.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'summary' => 'description',
            'google_play' => 'Google Play link',
            'app_store' => 'App Store link',
            'screenshots.*' => 'screenshot',
        ];
    }

    /**
     * The project's text, links and settings, ready to save. Images are handled apart.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return [
            'name' => $this->validated('name'),
            'label' => $this->validated('label') ?? Str::limit($this->validated('name'), 40, ''),
            'native_name' => $this->validated('native_name'),
            'summary' => $this->validated('summary'),
            'category' => $this->validated('category'),
            'technologies' => $this->commaList($this->validated('technologies')),
            'role' => $this->validated('role'),
            'company' => $this->validated('company'),
            'platforms' => array_values($this->validated('platforms') ?? []),
            'color' => Str::lower($this->validated('color') ?? '#2456e6'),
            'links' => array_filter([
                'Google Play' => $this->validated('google_play'),
                'App Store' => $this->validated('app_store'),
                'Website' => $this->validated('website'),
            ]),
            'is_featured' => $this->boolean('is_featured'),
            'is_published' => $this->boolean('is_published'),
        ];
    }

    /**
     * The saved screenshots that weren't ticked for removal.
     *
     * @return list<string>
     */
    public function keptScreenshots(): array
    {
        return array_values(array_diff($this->project()?->screenshots ?? [], $this->input('remove_screenshots') ?? []));
    }

    private function project(): ?PortfolioProject
    {
        return $this->route('project');
    }
}
