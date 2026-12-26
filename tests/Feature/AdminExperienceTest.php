<?php

namespace Tests\Feature;

use App\Models\PortfolioExperience;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminExperienceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->signInAsAdmin();
    }

    public function test_added_job_appears_first_on_the_site(): void
    {
        $this->post('/admin/experience', $this->details([
            'employment_type' => 'Contract',
            'location' => 'Remote',
            'is_current' => 1,
            'ended_on' => '',
            'description' => 'Payments team.',
            'highlights' => "Built the app\r\n\r\nLed releases",
            'tags' => 'Flutter, Dart',
            'website' => 'https://example.com',
        ]))->assertRedirect('/admin/experience');

        $job = PortfolioExperience::query()->inDisplayOrder()->first();

        $this->assertSame('Nov 2024 – Present', $job->period);
        $this->assertSame(['Built the app', 'Led releases'], $job->highlights);
        $this->assertSame('AT', $job->initials);

        $this->get('/')
            ->assertSeeInOrder(['Acme Tools', '· Contract · Remote', 'Nov 2024 – Present', 'Payments team.', 'Led releases', 'PayChoice'])
            ->assertSee('href="https://example.com"', false);
    }

    public function test_starting_jobs_can_be_saved_unchanged(): void
    {
        foreach (PortfolioExperience::query()->get() as $job) {
            $before = $job->toPortfolioArray();
            $this->get("/admin/experience/{$job->id}")->assertOk()->assertSee($job->company);

            $this->put("/admin/experience/{$job->id}", [
                ...$job->only('company', 'role', 'employment_type', 'location', 'context', 'initials'),
                'started_on' => $job->started_on?->format('Y-m'),
                'ended_on' => $job->ended_on?->format('Y-m'),
                'highlights' => implode("\n", $job->highlights),
                'tags' => implode(', ', $job->tags),
                'is_published' => 1,
            ])->assertSessionHasNoErrors();

            $this->assertSame($before, $job->refresh()->toPortfolioArray());
        }
    }

    public function test_starting_periods_match_their_dates(): void
    {
        $datedJobs = array_filter(config('portfolio.experience'), fn (array $job): bool => isset($job['started_on']));

        $this->assertNotEmpty($datedJobs);

        foreach ($datedJobs as $job) {
            $model = new PortfolioExperience($job);

            $this->assertSame($job['period'], PortfolioExperience::formatPeriod($model->started_on, $model->ended_on));
        }
    }

    public function test_job_known_only_by_its_year_can_be_given_real_dates(): void
    {
        $job = PortfolioExperience::query()->inDisplayOrder()->first();
        $job->update(['period' => '2018', 'started_on' => null, 'ended_on' => null]);

        $this->get("/admin/experience/{$job->id}")->assertSee('The site shows “2018”.');

        $this->put("/admin/experience/{$job->id}", $this->details(['started_on' => '2018-06', 'ended_on' => '']))
            ->assertSessionHasErrors('ended_on');
        $this->assertSame('2018', $job->refresh()->period);

        $this->put("/admin/experience/{$job->id}", $this->details(['started_on' => '2018-06', 'ended_on' => '2018-08']))
            ->assertSessionHasNoErrors();
        $this->assertSame('Jun 2018 – Aug 2018', $job->refresh()->period);
    }

    public function test_dated_job_cannot_lose_its_dates(): void
    {
        $job = PortfolioExperience::query()->where('company', 'PayChoice')->first();

        $this->put("/admin/experience/{$job->id}", $this->details(['started_on' => '', 'ended_on' => '']))
            ->assertSessionHasErrors(['started_on', 'ended_on']);

        $this->assertSame('Mar 2023 – Nov 2026', $job->refresh()->period);
    }

    public function test_uploaded_logo_is_used_until_it_is_removed(): void
    {
        $this->post('/admin/experience', $this->details(['logo' => UploadedFile::fake()->image('logo.png', 800, 400)]));
        $job = PortfolioExperience::query()->inDisplayOrder()->first();

        $this->assertSame([200, 100], array_slice(getimagesizefromstring(Storage::disk('public')->get(substr($job->logo, strlen('storage/')))), 0, 2));
        $this->get('/')->assertOk()->assertSee(basename($job->logo), false);

        $this->put("/admin/experience/{$job->id}", $this->details(['remove_logo' => 1]));
        $this->assertNull($job->refresh()->logo);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_logo_address_can_be_set_and_cleared(): void
    {
        $this->post('/admin/experience', $this->details(['logo_url' => 'https://example.com/logo.png']));
        $job = PortfolioExperience::query()->inDisplayOrder()->first();

        $this->get('/')->assertOk()->assertSee('src="https://example.com/logo.png"', false);

        $this->put("/admin/experience/{$job->id}", $this->details(['logo_url' => '']));
        $this->assertNull($job->refresh()->logo);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    #[DataProvider('invalidDetails')]
    public function test_invalid_details_are_refused(array $input, string $field): void
    {
        $this->post('/admin/experience', $this->details($input))->assertSessionHasErrors($field);

        $this->assertDatabaseCount('portfolio_experiences', count(config('portfolio.experience')));
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: string}>
     */
    public static function invalidDetails(): array
    {
        return [
            'no company' => [['company' => ''], 'company'],
            'no job title' => [['role' => ''], 'role'],
            'end before start' => [['ended_on' => '2024-10'], 'ended_on'],
            'past job without an end' => [['ended_on' => ''], 'ended_on'],
            'date that is not a month' => [['started_on' => 'November'], 'started_on'],
            'unknown employment type' => [['employment_type' => 'Wizard'], 'employment_type'],
            'script as a website' => [['website' => 'javascript:alert(1)'], 'website'],
            'logo address without https' => [['logo_url' => 'http://example.com/logo.png'], 'logo_url'],
        ];
    }

    public function test_jobs_can_be_hidden_moved_and_deleted(): void
    {
        $order = fn (): array => PortfolioExperience::query()->inDisplayOrder()->pluck('company')->all();
        $job = PortfolioExperience::query()->where('company', 'MeTask')->first();

        $this->patch("/admin/experience/{$job->id}/publish", ['is_published' => 0]);
        $this->get('/')->assertDontSee('MeTask');

        $this->patch("/admin/experience/{$job->id}/move", ['direction' => 'up']);
        $this->assertSame(['PayChoice', 'Simaat', 'MolTaqa', 'MeTask', 'Safwa Tech', 'Al Riyadh (Elryad)'], $order());

        $this->delete("/admin/experience/{$job->id}")->assertRedirect('/admin/experience');
        $this->assertSame(['PayChoice', 'Simaat', 'MolTaqa', 'Safwa Tech', 'Al Riyadh (Elryad)'], $order());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function details(array $overrides = []): array
    {
        return [
            ...['company' => 'Acme Tools', 'role' => 'Engineer', 'started_on' => '2024-11', 'ended_on' => '2025-02', 'is_current' => 0, 'is_published' => 1],
            ...$overrides,
        ];
    }
}
