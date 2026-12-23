<x-admin-layout title="Enter the login code" lead="The code works for {{ config('admin.otp_ttl_minutes') }} minutes, once, and only in this browser.">
    @if (app()->environment('local') && config('mail.default') === 'log')
        <p class="card mb-6 p-4 text-sm leading-relaxed text-muted">
            Email isn’t set up on this computer, so no code was sent. To see one, run <code class="font-mono text-ink">php artisan admin:otp</code> in the project folder.
        </p>
    @endif

    <form method="POST" action="{{ route('admin.login.verify.store') }}" class="card flex flex-col gap-5 p-6">
        @csrf
        <x-admin.field name="code" label="Six-digit code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autofocus autocomplete="one-time-code" class="font-mono text-lg tracking-[0.4em]" />
        <button type="submit" data-busy-label="Checking…" class="btn btn-primary cursor-pointer">Sign in</button>
    </form>

    @error('email')
        <p class="mt-5 text-sm font-medium text-red-600 dark:text-red-400" role="alert">{{ $message }}</p>
    @enderror

    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 text-sm">
        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <button type="submit" data-resend-in="{{ $resendIn }}" data-busy-label="Sending…" class="cursor-pointer font-medium text-accent-text hover:underline disabled:cursor-default disabled:text-muted disabled:no-underline">Send a new code</button>
        </form>
        <a href="{{ route('admin.login') }}" class="font-medium text-muted hover:text-ink">Use a different email</a>
    </div>
</x-admin-layout>
