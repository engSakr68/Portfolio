<x-admin-layout title="Sign in">
    <div class="mx-auto max-w-md">
        <p class="eyebrow">Admin</p>
        <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight">Sign in with a one-time code</h1>
        <p class="mt-3 leading-relaxed text-muted">Enter the admin email. If it matches, a code is sent to that inbox.</p>

        <form method="POST" action="{{ route('admin.login.store') }}" class="card mt-8 flex flex-col gap-4 p-6">
            @csrf
            <label class="flex flex-col gap-2 text-sm font-medium">
                Email
                <input class="field" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            </label>
            @error('email')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
            <button type="submit" class="btn btn-primary">Send code</button>
        </form>
    </div>
</x-admin-layout>
