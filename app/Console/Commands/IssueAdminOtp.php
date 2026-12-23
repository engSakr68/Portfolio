<?php

namespace App\Console\Commands;

use App\Services\AdminOtp;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:otp')]
#[Description('Show a login code on your own machine when no mail is configured')]
class IssueAdminOtp extends Command
{
    public function handle(AdminOtp $otp): int
    {
        if (! app()->environment('local')) {
            $this->error('This command is only available locally.');

            return self::FAILURE;
        }

        $code = $otp->issueForLocalConsole();

        if ($code === null) {
            $this->error('Enter your email on the admin login page first, then run this again.');

            return self::FAILURE;
        }

        $this->warn('Local preview only. Type this code into the browser you entered your email in:');
        $this->line($code);

        return self::SUCCESS;
    }
}
