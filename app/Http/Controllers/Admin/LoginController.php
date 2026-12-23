<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminOtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('admin.login');
    }

    public function store(Request $request, AdminOtp $otp): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $otp->issue($validated['email']);

        $request->session()->put('admin_otp_email', $validated['email']);

        return redirect()
            ->route('admin.login.verify')
            ->with('status', 'If that email can sign in, a code was sent.');
    }

    public function verifyForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('admin_otp_email')) {
            return redirect()->route('admin.login');
        }

        return view('admin.verify');
    }

    public function verify(Request $request, AdminOtp $otp): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $email = (string) $request->session()->get('admin_otp_email');

        if (! $otp->verify($email, $validated['code'])) {
            return back()->withErrors(['code' => 'That code is not valid.']);
        }

        Auth::login($otp->adminUser());
        $request->session()->forget('admin_otp_email');
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
