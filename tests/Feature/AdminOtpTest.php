<?php

namespace Tests\Feature;

use App\Mail\AdminLoginCodeMail;
use App\Models\AdminOtpCode;
use App\Models\User;
use App\Services\AdminOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\TestWith;
use RuntimeException;
use Tests\TestCase;

class AdminOtpTest extends TestCase
{
    use RefreshDatabase;

    private AdminOtp $otp;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        $this->freezeSecond();
        $this->otp = $this->app->make(AdminOtp::class);
    }

    public function test_code_expires_after_five_minutes(): void
    {
        $first = $this->requestCode('browser-one');
        $second = $this->requestCode('browser-two');

        $this->travel(299)->seconds();
        $this->assertTrue($this->otp->verify('browser-one', $first));

        $this->travel(2)->seconds();
        $this->assertFalse($this->otp->verify('browser-two', $second));
    }

    public function test_code_works_only_once(): void
    {
        $code = $this->requestCode('browser');

        $this->assertTrue($this->otp->verify('browser', $code));
        $this->assertFalse($this->otp->verify('browser', $code));
    }

    public function test_new_code_cancels_the_earlier_one_from_the_same_browser(): void
    {
        $old = $this->requestCode('browser');
        $this->travel(61)->seconds();
        $new = $this->requestCode('browser');

        $this->assertSame(1, AdminOtpCode::query()->usable()->count());
        $this->assertTrue($this->otp->verify('browser', $new));
        $this->assertFalse($this->otp->verify('browser', $old));
    }

    public function test_stranger_can_neither_cancel_nor_use_the_administrators_code(): void
    {
        $code = $this->requestCode('admin-browser');
        $this->requestCode('stranger-browser');

        $this->assertFalse($this->otp->verify('stranger-browser', $code));
        $this->assertTrue($this->otp->verify('admin-browser', $code));
    }

    public function test_five_wrong_guesses_use_up_a_code(): void
    {
        $code = $this->requestCode('browser');

        for ($guess = 1; $guess <= 5; $guess++) {
            $this->assertFalse($this->otp->verify('browser', $this->wrong($code)));
        }

        $this->assertFalse($this->otp->verify('browser', $code));
    }

    public function test_another_code_can_be_requested_after_a_minute(): void
    {
        $this->post('/admin/login', ['email' => config('admin.email')])->assertSessionHasNoErrors();
        $this->post('/admin/login', ['email' => config('admin.email')])
            ->assertSessionHasErrors(['email' => 'Wait 60 seconds before asking for another code.']);
        $this->get('/admin/login/verify')->assertOk()->assertSee('data-resend-in="60"', false);

        $this->travel(61)->seconds();
        $this->post('/admin/login', ['email' => config('admin.email')])->assertSessionHasNoErrors();

        Mail::assertSentCount(2);
    }

    public function test_codes_are_limited_across_all_visitors_until_the_login_is_unlocked(): void
    {
        for ($request = 1; $request <= 10; $request++) {
            $this->requestCode("browser-{$request}");
        }

        $this->assertThrows(
            fn () => $this->otp->issue(config('admin.email'), 'one-more-browser'),
            ValidationException::class,
            'Too many codes were requested.',
        );

        $this->artisan('admin:unlock')->assertSuccessful();
        $this->requestCode('one-more-browser');
        Mail::assertSentCount(11);
    }

    public function test_wrong_guesses_are_limited_across_all_visitors_until_the_login_is_unlocked(): void
    {
        for ($browser = 1; $browser <= 4; $browser++) {
            $code = $this->requestCode("stranger-{$browser}");

            for ($guess = 1; $guess <= 5; $guess++) {
                $this->otp->verify("stranger-{$browser}", $this->wrong($code));
            }
        }

        $code = $this->requestCode('admin-browser');

        $this->assertThrows(
            fn () => $this->otp->verify('admin-browser', $code),
            ValidationException::class,
            'Sign-in is closed after too many wrong codes.',
        );

        $this->artisan('admin:unlock')->assertSuccessful();
        $this->assertTrue($this->otp->verify('admin-browser', $code));
    }

    public function test_refused_emails_do_not_use_up_the_administrators_codes(): void
    {
        for ($request = 1; $request <= 11; $request++) {
            $this->assertThrows(
                fn () => $this->otp->issue('someone@example.org', 'browser'),
                ValidationException::class,
                'Unauthorized.',
            );
        }

        $this->assertTrue($this->otp->verify('browser', $this->requestCode('browser')));
    }

    public function test_administrators_email_is_accepted_in_any_letter_case(): void
    {
        $this->post('/admin/login', ['email' => strtoupper(config('admin.email'))])
            ->assertRedirect('/admin/login/verify')
            ->assertSessionHasNoErrors();

        Mail::assertSent(AdminLoginCodeMail::class, config('admin.email'));
    }

    #[TestWith(['', 'mohamedsabersakr@gmail.com'])]
    #[TestWith(['someone@example.org', 'someone@example.org'])]
    public function test_owner_is_the_administrator_unless_the_server_names_another(string $setting, string $administrator): void
    {
        $original = [$_ENV['ADMIN_EMAIL'] ?? null, $_SERVER['ADMIN_EMAIL'] ?? null];

        try {
            $_ENV['ADMIN_EMAIL'] = $_SERVER['ADMIN_EMAIL'] = $setting;

            $this->assertSame($administrator, (require config_path('admin.php'))['email']);
        } finally {
            [$_ENV['ADMIN_EMAIL'], $_SERVER['ADMIN_EMAIL']] = $original;
        }
    }

    public function test_nobody_can_sign_in_when_no_admin_email_is_configured(): void
    {
        config(['admin.email' => null]);

        $this->assertThrows(fn () => $this->otp->issue('', 'browser'), ValidationException::class);

        $this->assertFalse($this->otp->isAdminEmail(''));
        $this->assertDatabaseEmpty('admin_otp_codes');
        Mail::assertNothingSent();
    }

    public function test_failed_email_is_reported_and_can_be_retried_at_once(): void
    {
        $workingMailer = Mail::getFacadeRoot();
        Mail::shouldReceive('to->send')->once()->andThrow(new RuntimeException('SMTP is down'));

        $this->post('/admin/login', ['email' => config('admin.email')])->assertSessionHasErrors('email');

        $this->assertDatabaseEmpty('admin_otp_codes');

        Mail::swap($workingMailer);
        $this->post('/admin/login', ['email' => config('admin.email')])->assertSessionHasNoErrors();
        Mail::assertSentCount(1);
    }

    public function test_server_without_a_mailer_says_so_instead_of_pretending_to_send(): void
    {
        config(['mail.default' => 'log']);

        $this->post('/admin/login', ['email' => config('admin.email')])->assertSessionHasErrors('email');

        $this->assertDatabaseEmpty('admin_otp_codes');
    }

    public function test_local_command_shows_a_code_for_the_browser_that_is_waiting(): void
    {
        config(['mail.default' => 'log']);
        $this->app['env'] = 'local';

        $this->artisan('admin:otp')->assertFailed();

        $this->otp->issue(config('admin.email'), 'browser');
        Artisan::call('admin:otp');
        preg_match('/^\d{6}$/m', Artisan::output(), $code);

        $this->assertTrue($this->otp->verify('browser', $code[0]));
    }

    public function test_local_command_refuses_to_run_on_a_server(): void
    {
        $this->app['env'] = 'production';

        $this->artisan('admin:otp')->assertFailed();
    }

    public function test_signing_in_changes_the_session_and_logging_out_ends_it(): void
    {
        $this->post('/admin/login', ['email' => config('admin.email')]);
        $sessionId = session()->getId();

        $this->post('/admin/login/verify', ['code' => Mail::sent(AdminLoginCodeMail::class)->first()->code])
            ->assertRedirect('/admin');

        $this->assertNotSame($sessionId, session()->getId());
        $this->assertAuthenticated();

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_every_admin_route_turns_away_guests_and_other_users(): void
    {
        $routes = collect($this->app['router']->getRoutes()->getRoutes())
            ->filter(fn (Route $route): bool => str_starts_with((string) $route->getName(), 'admin.'))
            ->reject(fn (Route $route): bool => str_starts_with($route->getName(), 'admin.login'));

        $this->assertGreaterThan(20, $routes->count());

        foreach ($routes as $route) {
            $url = '/'.preg_replace('/\{\w+\}/', '1', $route->uri());
            $this->assertSame('/admin/login', parse_url((string) $this->call($route->methods()[0], $url)->headers->get('Location'), PHP_URL_PATH), $route->getName());
        }

        $this->seed();
        $this->actingAs(User::factory()->create(['email' => 'someone@example.org']));

        foreach ($routes as $route) {
            $url = '/'.preg_replace('/\{\w+\}/', '1', $route->uri());
            $this->assertSame(403, $this->call($route->methods()[0], $url)->status(), $route->getName());
        }
    }

    public function test_forms_sent_from_another_site_are_refused(): void
    {
        // Laravel skips this check while the environment is "testing".
        $this->app['env'] = 'production';

        $this->post('/admin/login', ['email' => config('admin.email')])->assertStatus(419);

        $this->actingAs(User::factory()->create(['email' => config('admin.email')]));
        $this->delete('/admin/cv')->assertStatus(419);
        $this->post('/admin/logout')->assertStatus(419);
        $this->assertAuthenticated();
    }

    public function test_admin_pages_stay_out_of_caches_search_results_and_frames(): void
    {
        $this->get('/admin/login')
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    private function requestCode(string $browser): string
    {
        $this->otp->issue(config('admin.email'), $browser);

        return Mail::sent(AdminLoginCodeMail::class)->last()->code;
    }

    private function wrong(string $code): string
    {
        return $code === '000000' ? '111111' : '000000';
    }
}
