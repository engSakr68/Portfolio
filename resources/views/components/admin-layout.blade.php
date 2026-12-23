@props(['title' => 'Admin'])

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex,nofollow">
        <title>{{ $title }} · {{ config('portfolio.profile.name') }}</title>
        <script>
            (() => {
                const root = document.documentElement;
                let saved = null;
                try { saved = localStorage.getItem('theme'); } catch {}
                root.dataset.theme = saved === 'light' || saved === 'dark'
                    ? saved
                    : (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            })();
        </script>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-canvas font-sans text-base text-ink antialiased">
        <header class="border-b border-line bg-surface">
            <div class="wrap flex h-16 items-center gap-3">
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}" class="mr-auto font-display text-lg font-semibold tracking-tight">Portfolio admin</a>
                <a href="{{ route('home') }}" class="text-sm font-medium text-muted hover:text-ink">View site</a>
                @auth
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary px-3.5 py-2 text-sm">Log out</button>
                    </form>
                @endauth
            </div>
        </header>

        <main class="wrap py-10">
            @if (session('status'))
                <p class="mb-6 rounded-2xl bg-accent-soft px-4 py-3 text-sm text-accent-text" role="status">{{ session('status') }}</p>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
