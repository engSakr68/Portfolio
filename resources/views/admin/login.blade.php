<x-admin-layout title="Sign in with a one-time code" lead="Enter the admin email. If it matches, a six-digit code is sent to that inbox.">
    <form method="POST" action="{{ route('admin.login.store') }}" class="card flex flex-col gap-5 p-6">
        @csrf
        <x-admin.field name="email" label="Email" type="email" required autofocus autocomplete="username" />
        <button type="submit" data-busy-label="Sending…" class="btn btn-primary cursor-pointer">Send code</button>
    </form>
</x-admin-layout>
