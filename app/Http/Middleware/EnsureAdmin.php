<?php

namespace App\Http\Middleware;

use App\Services\AdminOtp;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function __construct(private AdminOtp $otp) {}

    /**
     * Runs after the "auth" middleware, so only a signed-in user who isn't the administrator is turned away here.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($this->otp->isAdminEmail((string) $request->user()?->email), 403);

        return $next($request);
    }
}
