<?php

namespace App\Services;

use App\Mail\AdminLoginCodeMail;
use App\Models\AdminOtpCode;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

/**
 * Signs the administrator in with one-time codes sent by email.
 *
 * Every code belongs to the browser that asked for it. A stranger who requests
 * a code can't cancel or use the one the administrator is waiting for.
 */
class AdminOtp
{
    private const HOURLY_CODES = 'admin-otp.codes.hour';

    private const DAILY_CODES = 'admin-otp.codes.day';

    private const WRONG_GUESSES = 'admin-otp.wrong-guesses';

    public function adminEmail(): string
    {
        return Str::lower(trim((string) config('admin.email')));
    }

    public function isAdminEmail(string $email): bool
    {
        return $this->adminEmail() !== '' && Str::lower(trim($email)) === $this->adminEmail();
    }

    /**
     * Email a login code to the administrator.
     *
     * Any other address is refused before the limits below, so strangers can't use up
     * the administrator's codes. The route's own throttle still slows them down.
     *
     * @throws ValidationException
     */
    public function issue(string $email, string $browser): void
    {
        if (! $this->isAdminEmail($email)) {
            throw ValidationException::withMessages([
                'email' => 'Unauthorized. This email is not allowed to sign in.',
            ])->status(403);
        }

        $this->ensureCodeCanBeRequested($browser);

        RateLimiter::hit($this->resendKey($browser), (int) config('admin.otp_resend_seconds'));
        RateLimiter::hit(self::HOURLY_CODES, 60 * 60);
        RateLimiter::hit(self::DAILY_CODES, 24 * 60 * 60);

        $this->forgetOldCodes($browser);

        $code = $this->newCode();
        $record = AdminOtpCode::query()->create([
            'email' => $this->adminEmail(),
            'browser_hash' => $this->hashBrowser($browser),
            ...$this->freshCodeAttributes($code),
        ]);

        if (app()->environment('local') && config('mail.default') === 'log') {
            // Mailing would write the code to the log. "php artisan admin:otp" shows one instead.
            return;
        }

        try {
            $this->send($code);
        } catch (Throwable $exception) {
            report($exception);
            $record->delete();
            RateLimiter::clear($this->resendKey($browser));

            throw ValidationException::withMessages([
                'email' => 'The code could not be emailed. Check the mail settings on the server, then try again.',
            ]);
        }
    }

    /**
     * Check a code typed into the browser that requested it. A correct code works once.
     *
     * @throws ValidationException
     */
    public function verify(string $browser, string $code): bool
    {
        $record = AdminOtpCode::query()
            ->usable()
            ->where('email', $this->adminEmail())
            ->where('browser_hash', $this->hashBrowser($browser))
            ->latest('id')
            ->first();

        if ($record === null) {
            return false;
        }

        $this->ensureGuessingIsAllowed();

        // The database counts the guess before it is checked, so guesses sent at the same moment can't share one attempt.
        $counted = AdminOtpCode::query()
            ->whereKey($record->id)
            ->usable()
            ->where('attempts', '<', (int) config('admin.otp_max_attempts'))
            ->increment('attempts');

        if ($counted === 0) {
            return false;
        }

        if (! Hash::check($code, $record->code_hash)) {
            RateLimiter::hit(self::WRONG_GUESSES, 24 * 60 * 60);

            return false;
        }

        return AdminOtpCode::query()->whereKey($record->id)->usable()->update(['consumed_at' => now()]) === 1;
    }

    /**
     * Seconds until this browser may ask for another code.
     */
    public function secondsUntilResend(string $browser): int
    {
        return RateLimiter::tooManyAttempts($this->resendKey($browser), 1)
            ? max(1, RateLimiter::availableIn($this->resendKey($browser)))
            : 0;
    }

    /**
     * Swap the code of the latest login request for a new one and return it, for the local
     * Artisan helper only. Null when no browser is waiting for a code.
     */
    public function issueForLocalConsole(): ?string
    {
        $record = AdminOtpCode::query()
            ->where('email', $this->adminEmail())
            ->whereNotNull('browser_hash')
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if ($record === null) {
            return null;
        }

        $code = $this->newCode();
        $record->update($this->freshCodeAttributes($code));

        return $code;
    }

    /**
     * Lift the limits that count every visitor together.
     */
    public function unlock(): void
    {
        RateLimiter::clear(self::HOURLY_CODES);
        RateLimiter::clear(self::DAILY_CODES);
        RateLimiter::clear(self::WRONG_GUESSES);
    }

    public function adminUser(): User
    {
        return User::query()->firstOrCreate(
            ['email' => $this->adminEmail()],
            [
                'name' => config('portfolio.profile.name'),
                'password' => Str::password(32),
            ],
        );
    }

    private function ensureCodeCanBeRequested(string $browser): void
    {
        $seconds = $this->secondsUntilResend($browser);

        if ($seconds > 0) {
            throw ValidationException::withMessages([
                'email' => "Wait {$seconds} seconds before asking for another code.",
            ]);
        }

        $limits = [
            self::HOURLY_CODES => (int) config('admin.otp_max_codes_per_hour'),
            self::DAILY_CODES => (int) config('admin.otp_max_codes_per_day'),
        ];

        foreach ($limits as $key => $maximum) {
            if (RateLimiter::tooManyAttempts($key, $maximum)) {
                throw ValidationException::withMessages(['email' => 'Too many codes were requested. '.$this->tryAgainIn($key)]);
            }
        }
    }

    private function ensureGuessingIsAllowed(): void
    {
        if (RateLimiter::tooManyAttempts(self::WRONG_GUESSES, (int) config('admin.otp_max_wrong_guesses_per_day'))) {
            throw ValidationException::withMessages(['code' => 'Sign-in is closed after too many wrong codes. '.$this->tryAgainIn(self::WRONG_GUESSES)]);
        }
    }

    private function tryAgainIn(string $key): string
    {
        $wait = now()->addSeconds(RateLimiter::availableIn($key))->diffForHumans(syntax: true, parts: 1);

        return "Try again in {$wait}.";
    }

    /**
     * Cancel the codes this browser asked for earlier, and clear out old rows.
     */
    private function forgetOldCodes(string $browser): void
    {
        AdminOtpCode::query()
            ->where('browser_hash', $this->hashBrowser($browser))
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        AdminOtpCode::query()->where('expires_at', '<', now()->subWeek())->delete();
    }

    private function send(string $code): void
    {
        if (config('mail.default') === 'log') {
            throw new RuntimeException('Login codes need a real mailer. MAIL_MAILER is set to "log".');
        }

        Mail::to($this->adminEmail())->send(new AdminLoginCodeMail($code));
    }

    private function newCode(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * @return array{code_hash: string, expires_at: Carbon, attempts: int}
     */
    private function freshCodeAttributes(string $code): array
    {
        return [
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes((int) config('admin.otp_ttl_minutes')),
            'attempts' => 0,
        ];
    }

    private function hashBrowser(string $browser): string
    {
        return hash('sha256', $browser);
    }

    private function resendKey(string $browser): string
    {
        return 'admin-otp.resend.'.$this->hashBrowser($browser);
    }
}
