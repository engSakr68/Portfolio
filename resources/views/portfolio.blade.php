<!DOCTYPE html>
<html lang="en" class="scroll-smooth motion-reduce:scroll-auto">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <x-portfolio.meta :$profile />

        {{-- Apply the saved theme before the first paint, so the page never flashes. --}}
        <script>
            (() => {
                const root = document.documentElement;
                let saved = null;

                try {
                    saved = localStorage.getItem('theme');
                } catch {}

                root.dataset.theme = saved === 'light' || saved === 'dark'
                    ? saved
                    : (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                root.classList.add('js');
            })();
        </script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <x-portfolio.analytics />
    </head>
    <body class="bg-canvas font-sans text-base text-ink antialiased">
        <a href="#main" class="sr-only rounded-lg bg-accent px-4 py-2 font-semibold text-white focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50">Skip to content</a>

        <x-portfolio.header :$profile :$cv />

        <main id="main">
            <x-portfolio.hero :$profile :$stats :$contactLinks :$cv />
            @if ($apps->isNotEmpty())
                <x-portfolio.apps :$apps :$publishedApps :$otherApps :$profile :$contactLinks />
            @endif
            <x-portfolio.expertise :$expertise :$industries />
            <x-portfolio.experience :$experience :$education :$profile />
            <x-portfolio.full-stack :$stack />
            <x-portfolio.github :$github :account="$profile['github']" />
            <x-portfolio.contact :$profile :$contactLinks />
        </main>

        <x-portfolio.footer :$profile :$contactLinks :$hasAdmin />
        <x-portfolio.install-app :app="config('portfolio.mobile_app')" />
    </body>
</html>
