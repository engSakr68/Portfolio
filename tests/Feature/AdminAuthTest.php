<?php

namespace Tests\Feature;

use App\Mail\AdminLoginCodeMail;
use App\Models\AdminOtpCode;
use App\Services\AdminOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_loads(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Sign in with a one-time code');
    }

    public function test_unauthenticated_admin_routes_are_rejected(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->post('/admin/cv')->assertRedirect(route('admin.login'));
        $this->post('/admin/photo')->assertRedirect(route('admin.login'));
        $this->get('/admin/projects/1')->assertRedirect(route('admin.login'));
    }

    public function test_admin_email_receives_a_hashed_code_that_is_not_logged(): void
    {
        Mail::fake();
        Log::spy();

        $this->post('/admin/login', ['email' => config('admin.email')])
            ->assertRedirect(route('admin.login.verify'));

        Mail::assertSent(AdminLoginCodeMail::class, function (AdminLoginCodeMail $mail): bool {
            $this->assertMatchesRegularExpression('/^\d{6}$/', $mail->code);

            return true;
        });

        $this->assertSame(1, AdminOtpCode::query()->count());
        $this->assertNotSame(
            Mail::sent(AdminLoginCodeMail::class)->first()->code,
            AdminOtpCode::query()->first()->code_hash,
        );

        Log::shouldNotHaveReceived('info');
        Log::shouldNotHaveReceived('debug');
        Log::shouldNotHaveReceived('warning');
    }

    #[TestWith(['someone@example.com'])]
    #[TestWith(['admin@example.com.attacker.test'])]
    #[TestWith(['admin+other@example.com'])]
    public function test_other_emails_are_refused_as_unauthorized(string $email): void
    {
        Mail::fake();

        $this->from('/admin/login')
            ->followingRedirects()
            ->post('/admin/login', ['email' => $email])
            ->assertOk()
            ->assertSee('Sign in with a one-time code')
            ->assertSee('Unauthorized. This email is not allowed to sign in.');

        $this->get('/admin/login/verify')->assertRedirect(route('admin.login'));
        $this->postJson('/admin/login', ['email' => $email])->assertForbidden();

        Mail::assertNothingSent();
        $this->assertSame(0, AdminOtpCode::query()->count());
    }

    public function test_valid_code_opens_the_dashboard(): void
    {
        Mail::fake();
        Http::fake(['api.github.com/*' => Http::response([], 500)]);

        $this->seed();

        $this->post('/admin/login', ['email' => config('admin.email')]);

        $code = Mail::sent(AdminLoginCodeMail::class)->first()->code;

        $this->post('/admin/login/verify', ['code' => $code])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Published projects');

        $this->get('/admin/projects')
            ->assertSee('GymLeads FrontDesk')
            ->assertSee('O2 Performance');
    }

    public function test_log_mailer_on_a_local_machine_does_not_send_or_store_the_plain_code(): void
    {
        Mail::fake();
        config(['mail.default' => 'log']);
        $this->app['env'] = 'local';

        $this->app->make(AdminOtp::class)->issue(config('admin.email'), 'browser');

        Mail::assertNothingSent();
        $this->assertSame(1, AdminOtpCode::query()->count());
        $this->assertNotEmpty(AdminOtpCode::query()->first()->code_hash);
    }
}
