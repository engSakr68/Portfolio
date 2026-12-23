<?php

namespace App\Http\Middleware;

use App\Services\AdminOtp;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function __construct(private AdminOtp $otp) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $this->otp->isAdminEmail((string) $user->email)) {
            return redirect()->guest(route('admin.login'));
        }

        return $next($request);
    }
}
