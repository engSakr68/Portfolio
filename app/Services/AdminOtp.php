<?php

namespace App\Services;

use App\Mail\AdminLoginCodeMail;
use App\Models\AdminOtpCode;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminOtp
{
    public function adminEmail(): string
    {
        return Str::lower(config('admin.email'));
    }

    public function isAdminEmail(string $email): bool
    {
        return Str::lower(trim($email)) === $this->adminEmail();
    }

    /**
     * Create a login code for the admin address. Other addresses are ignored.
     * The plain code is never written to the application log.
     */
    public function issue(string $email): void
    {
        if (! $this->isAdminEmail($email)) {
            return;
        }

        $code = (string) random_int(100000, 999999);

        AdminOtpCode::query()
            ->where('email', $this->adminEmail())
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        AdminOtpCode::query()->create([
            'email' => $this->adminEmail(),
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes((int) config('admin.otp_ttl_minutes')),
            'attempts' => 0,
        ]);

        if (config('mail.default') === 'log') {
            // Local preview keeps MAIL_MAILER=log. Do not put the code in the log.
            return;
        }

        Mail::to($this->adminEmail())->send(new AdminLoginCodeMail($code));
    }

    /**
     * Issue a code and return it only for the local artisan helper.
     * Callers must not log the returned value.
     */
    public function issueForLocalConsole(): string
    {
        $code = (string) random_int(100000, 999999);

        AdminOtpCode::query()
            ->where('email', $this->adminEmail())
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        AdminOtpCode::query()->create([
            'email' => $this->adminEmail(),
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes((int) config('admin.otp_ttl_minutes')),
            'attempts' => 0,
        ]);

        return $code;
    }

    public function verify(string $email, string $code): bool
    {
        if (! $this->isAdminEmail($email)) {
            return false;
        }

        $record = AdminOtpCode::query()
            ->where('email', $this->adminEmail())
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if ($record === null || $record->expires_at->isPast()) {
            return false;
        }

        if ($record->attempts >= (int) config('admin.otp_max_attempts')) {
            return false;
        }

        $record->increment('attempts');

        if (! Hash::check($code, $record->code_hash)) {
            return false;
        }

        $record->forceFill(['consumed_at' => now()])->save();

        return true;
    }

    public function adminUser(): User
    {
        return User::query()->firstOrCreate(
            ['email' => $this->adminEmail()],
            [
                'name' => 'Mohamed Saber',
                'password' => Str::password(32),
            ],
        );
    }
}
