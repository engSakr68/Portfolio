<?php

namespace Tests\Feature;

use App\Models\PortfolioCv;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioAdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake([
            'api.github.com/users/engSakr68/repos*' => Http::response([]),
            'api.github.com/users/engSakr68' => Http::response([
                'login' => 'engSakr68',
                'name' => 'Mohamed Saber',
                'html_url' => 'https://github.com/engSakr68',
                'public_repos' => 0,
            ]),
        ]);
    }

    public function test_homepage_shows_the_two_new_projects_from_config_before_seeding(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('GymLeads FrontDesk');
        $response->assertSee('O2 Performance');
        $response->assertSee('https://play.google.com/store/apps/details?id=com.frontDesk.gymLeads', false);
        $response->assertSee('https://apps.apple.com/us/app/gymleads-frontdesk/id6504162475', false);
        $response->assertSee('https://play.google.com/store/apps/details?id=com.GymVue.O2Performance', false);
        $response->assertSee('https://apps.apple.com/us/app/o2-performance/id6737245216', false);
        $response->assertDontSee('Download My CV');
        $this->get('/cv')->assertNotFound();
    }

    public function test_seeded_homepage_keeps_the_new_projects_and_hides_cv_until_uploaded(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('GymLeads FrontDesk')
            ->assertSee('O2 Performance')
            ->assertDontSee('Download My CV');
    }

    public function test_uploaded_cv_can_be_downloaded_from_the_public_page(): void
    {
        Storage::fake('local');
        $this->seed();

        $admin = User::factory()->create(['email' => config('admin.email')]);

        $this->actingAs($admin)
            ->post('/admin/cv', [
                'cv' => UploadedFile::fake()->create('mohamed-saber-cv.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect();

        $this->assertTrue(PortfolioCv::query()->exists());

        $this->get('/')
            ->assertOk()
            ->assertSee('Download My CV');

        $this->get('/cv')
            ->assertOk()
            ->assertDownload('Mohamed_Saber_CV.pdf');
    }
}
