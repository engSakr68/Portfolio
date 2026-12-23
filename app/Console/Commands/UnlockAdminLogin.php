<?php

namespace App\Console\Commands;

use App\Services\AdminOtp;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:unlock')]
#[Description('Reopen the admin login after too many codes or wrong guesses')]
class UnlockAdminLogin extends Command
{
    public function handle(AdminOtp $otp): int
    {
        $otp->unlock();

        $this->components->info('The admin login is open again.');

        return self::SUCCESS;
    }
}
