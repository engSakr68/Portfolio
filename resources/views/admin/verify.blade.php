<x-admin-layout title="Enter code">
    <div class="mx-auto max-w-md">
        <p class="eyebrow">Admin</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight">Enter the login code</h1>
        <p class="mt-3 leading-relaxed text-muted">The code expires in {{ config('admin.otp_ttl_minutes') }} minutes.</p>

        @if (app()->environment('local') && config('mail.default') === 'log')
            <p class="card mt-6 p-4 text-sm leading-relaxed text-muted">
                Mail is set to <span class="font-mono">log</span>, so this preview does not send email and does not write the code to the log.
                On this machine, run <span class="font-mono">php artisan admin:otp</span> to print a local code.
            </p>
        @endif

        <form method="POST" action="{{ route('admin.login.verify.store') }}" class="card mt-8 flex flex-col gap-4 p-6">
            @csrf
            <label class="flex flex-col gap-2 text-sm font-medium">
                Six-digit code
                <input class="field tracking-[0.4em]" type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="one-time-code">
            </label>
            @error('code')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
            <button type="submit" class="btn btn-primary">Continue</button>
        </form>

        <p class="mt-4 text-sm text-muted"><a href="{{ route('admin.login') }}" class="text-accent-text hover:underline">Use a different email</a></p>
    </div>
</x-admin-layout>
