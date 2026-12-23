<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminOtp;
use App\Services\PortfolioContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Session key for the address the visitor typed.
     */
    private const EMAIL = 'admin_otp_email';

    /**
     * Session key for the random token that ties a code to this browser.
     */
    private const BROWSER = 'admin_otp_browser';

    public function create(): View
    {
        return view('admin.login');
    }

    /**
     * Send a code. The "Send a new code" button posts here too.
     */
    public function store(Request $request, AdminOtp $otp): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        if (! $request->session()->has(self::BROWSER)) {
            $request->session()->put(self::BROWSER, Str::random(64));
        }

        $otp->issue($validated['email'], $request->session()->get(self::BROWSER));

        $request->session()->put(self::EMAIL, $validated['email']);

        return redirect()
            ->route('admin.login.verify')
            ->with('status', 'If that email can sign in, a code is on its way.');
    }

    public function verifyForm(Request $request, AdminOtp $otp): View|RedirectResponse
    {
        if (! $request->session()->has(self::EMAIL)) {
            return redirect()->route('admin.login');
        }

        return view('admin.verify', [
            'email' => $request->session()->get(self::EMAIL),
            'resendIn' => $otp->secondsUntilResend($request->session()->get(self::BROWSER)),
        ]);
    }

    public function verify(Request $request, AdminOtp $otp, PortfolioContent $content): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'digits:6'],
        ]);

        $browser = (string) $request->session()->get(self::BROWSER);

        if ($browser === '' || ! $otp->verify($browser, $validated['code'])) {
            return back()->withErrors(['code' => 'That code is wrong or has expired. Check it, or send a new one.']);
        }

        Auth::login($otp->adminUser());
        $request->session()->forget([self::EMAIL, self::BROWSER]);
        $request->session()->regenerate();

        $content->importDefaults();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'You are logged out.');
    }
}
