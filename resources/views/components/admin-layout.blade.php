@props(['title' => 'Admin', 'lead' => null])

@php
    $sections = [
        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Overview', 'icon' => 'grid'],
        ['route' => 'admin.cv.edit', 'pattern' => 'admin.cv.*', 'label' => 'CV', 'icon' => 'document'],
        ['route' => 'admin.profile.edit', 'pattern' => 'admin.profile.*', 'label' => 'Profile', 'icon' => 'user'],
        ['route' => 'admin.projects.index', 'pattern' => 'admin.projects.*', 'label' => 'Projects', 'icon' => 'device'],
        ['route' => 'admin.experience.index', 'pattern' => 'admin.experience.*', 'label' => 'Experience', 'icon' => 'briefcase'],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex,nofollow">
        <title>{{ $title }} · {{ config('portfolio.profile.name') }}</title>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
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
        @vite(['resources/css/app.css', 'resources/js/admin.js'])
    </head>
    <body class="min-h-dvh bg-canvas font-sans text-base text-ink antialiased">
        <a href="#main" class="sr-only rounded-lg bg-accent px-4 py-2 font-semibold text-white focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50">Skip to content</a>

        <header class="border-b border-line bg-surface">
            <div class="wrap flex h-16 items-center gap-2">
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}" class="mr-auto font-display text-lg font-semibold tracking-tight"><span class="sm:hidden">Admin</span><span class="max-sm:hidden">Portfolio admin</span></a>
                <button type="button" data-theme-toggle aria-label="Switch theme" class="icon-btn cursor-pointer">
                    <x-icon name="moon" class="size-5 dark:hidden" />
                    <x-icon name="sun" class="hidden size-5 dark:block" />
                </button>
                <a href="{{ route('home') }}" class="btn btn-secondary px-3.5 py-2 text-sm">View site</a>
                @auth
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary cursor-pointer px-3.5 py-2 text-sm">Log out</button>
                    </form>
                @endauth
            </div>
        </header>

        <div @class(['wrap py-8 lg:py-12', 'grid gap-8 lg:grid-cols-[12.5rem_minmax(0,1fr)] lg:gap-12' => auth()->check()])>
            @auth
                <nav aria-label="Admin sections" class="lg:sticky lg:top-8 lg:self-start">
                    <ul class="flex flex-wrap gap-1 lg:flex-col">
                        @foreach ($sections as $section)
                            <li>
                                <a
                                    href="{{ route($section['route']) }}"
                                    @if (request()->routeIs($section['pattern'])) aria-current="page" @endif
                                    class="flex items-center gap-2 rounded-xl px-3 py-2 text-[0.9375rem] font-medium whitespace-nowrap text-muted transition-colors lg:gap-3 lg:px-3.5 lg:py-2.5 hover:bg-surface-muted hover:text-ink aria-[current=page]:bg-accent-soft aria-[current=page]:text-accent-text"
                                >
                                    <x-icon :name="$section['icon']" class="size-4.5" />
                                    {{ $section['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endauth

            <main id="main" @class(['min-w-0', 'mx-auto max-w-md' => auth()->guest()])>
                @if (session('status'))
                    <p class="mb-6 rounded-2xl bg-accent-soft px-4 py-3 text-sm font-medium text-accent-text" role="status">{{ session('status') }}</p>
                @endif

                @if (auth()->check() && $errors->any())
                    <p class="mb-6 rounded-2xl bg-red-50 px-4 py-3 text-sm font-medium text-red-700 dark:bg-red-950/50 dark:text-red-300" role="alert">
                        Nothing was saved yet. Check the {{ $errors->count() === 1 ? 'field' : $errors->count().' fields' }} marked below.
                    </p>
                @endif

                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="font-display text-3xl font-semibold tracking-tight">{{ $title }}</h1>
                        @if ($lead)
                            <p class="mt-2 max-w-[60ch] leading-relaxed text-pretty text-muted">{{ $lead }}</p>
                        @endif
                    </div>
                    {{ $actions ?? '' }}
                </div>

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
