@props(['apps', 'profile', 'contactLinks'])

{{-- A phone with every app on it. resources/js/phone.js opens and closes the app screens. --}}
<div data-phone class="mx-auto w-full max-w-[19rem]">
    <div class="relative h-[34.5rem] overflow-hidden rounded-[2.9rem] border-[9px] border-bezel bg-linear-160 from-screen-top to-screen-bottom text-white shadow-lift">
        <div data-phone-home class="flex h-full flex-col px-4 pt-7 pb-4">
            <div class="flex flex-col items-center border-b border-white/15 pb-5 text-center">
                <time data-clock data-timezone="{{ $profile['timezone'] }}" class="font-display text-6xl leading-none font-semibold tracking-tight">{{ now($profile['timezone'])->format('H:i') }}</time>
                <span class="pt-2 text-sm text-white/75">My time in Cairo</span>
            </div>

            <ul class="grid min-h-0 grid-cols-4 content-start gap-y-3 overflow-y-auto pt-5 pb-2 [scrollbar-color:rgb(255_255_255/0.35)_transparent] [scrollbar-width:thin]">
                @foreach ($apps as $app)
                    <li>
                        <button type="button" data-open-app="{{ $app['slug'] }}" aria-label="About {{ $app['name'] }}" class="group flex w-full cursor-pointer flex-col items-center gap-1.5 rounded-xl py-1 focus-visible:outline-2 focus-visible:outline-white">
                            <x-app-icon :$app class="size-12 rounded-[0.9rem] text-xl transition-transform duration-150 group-hover:scale-105 group-active:scale-95 motion-reduce:transition-none" />
                            <span class="text-[0.6875rem] leading-tight">{{ $app['label'] }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>

            <p class="mt-auto pt-2 pb-3 text-center text-sm text-white/75">Tap an app to see what it does</p>

            <div class="grid grid-cols-4 justify-items-center rounded-[1.75rem] bg-white/12 py-2.5">
                <a href="{{ $contactLinks['call']['href'] }}" aria-label="Call" class="dock-action bg-white text-cta"><x-icon name="call" class="size-6" /></a>
                <a href="{{ $contactLinks['whatsapp']['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="dock-action bg-whatsapp text-[#062b14]"><x-icon name="whatsapp" class="size-6" /></a>
                <a href="{{ $contactLinks['telegram']['href'] }}" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="dock-action bg-telegram text-white"><x-icon name="telegram" class="size-6" /></a>
                <a href="{{ $contactLinks['email']['href'] }}" aria-label="Email" class="dock-action bg-accent text-white"><x-icon name="mail" class="size-6" /></a>
            </div>
        </div>

        @foreach ($apps as $app)
            <div data-app-screen="{{ $app['slug'] }}" role="region" aria-label="{{ $app['name'] }}" hidden class="app-screen absolute inset-0 flex flex-col bg-screen-bottom px-6 pt-7 pb-6">
                <button type="button" data-close-app class="-ml-3 flex cursor-pointer items-center gap-1.5 self-start rounded-lg px-3 py-2.5 text-sm font-medium text-[#9db4f0] hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-white">
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="size-4"><path d="M10 3 5 8l5 5" /></svg>
                    All apps
                </button>

                <div class="flex flex-col gap-4 pt-8">
                    <x-app-icon :$app class="size-20 rounded-3xl text-4xl" />
                    <div class="flex flex-col gap-1">
                        <p class="font-display text-2xl leading-tight font-semibold tracking-tight">{{ $app['name'] }}</p>
                        @if ($app['native_name'])
                            <p lang="ar" dir="rtl" class="self-start font-display text-lg text-white/75">{{ $app['native_name'] }}</p>
                        @endif
                        @if ($app['company'])
                            <p class="text-sm text-white/75">Built at {{ $app['company'] }}</p>
                        @endif
                    </div>
                    <p class="leading-relaxed">{{ $app['summary'] }}</p>
                </div>

                @if ($app['links'])
                    <div class="mt-auto flex flex-col gap-2">
                        @foreach ($app['links'] as $store => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 rounded-2xl bg-white px-4 py-3 font-semibold text-cta hover:bg-white/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                <x-store-icon :$store class="size-4" />
                                Open {{ $store }}<x-new-tab />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
