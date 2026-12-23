<?php

namespace App\Console\Commands;

use App\Services\AdminOtp;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:otp')]
#[Description('Print a local admin login code when mail is not configured to send')]
class IssueAdminOtp extends Command
{
    public function handle(AdminOtp $otp): int
    {
        if (! app()->environment('local')) {
            $this->error('This command is only available locally.');

            return self::FAILURE;
        }

        $code = $otp->issueForLocalConsole();

        $this->warn('Local preview only. This code is shown here because MAIL_MAILER=log does not send email.');
        $this->line($code);

        return self::SUCCESS;
    }
}
