<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-[#051411]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MENU — Crafted Flavours • Authentic Hospitality')</title>
    <meta name="description" content="@yield('meta_description', 'MENU brings elevated Sri Lankan gastronomy, daily gourmet buffet dining, smart workplace meal subscriptions, and bespoke luxury catering in Sri Lanka.')">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-clean.svg') }}">

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @if(request()->routeIs('website.home'))
        <link rel="preload" as="image" href="{{ asset('website/frames/journey/frame_000.webp') }}" type="image/webp" fetchpriority="high">
    @endif

    @vite(['resources/css/website.css', 'resources/js/website.js'])
    @stack('head')
</head>
<body class="bg-[#051411] text-[#F5F2EA] antialiased min-h-[100dvh] flex flex-col selection:bg-[#C9A050] selection:text-[#051411]">

    <!-- Subtle Hairline Gold Scroll Progress -->
    <div class="menu-scroll-progress" aria-hidden="true"></div>

    <!-- Refined Monolith Architectural Curtain (Home) / Snappy Veil (Subpages) -->
    @if(request()->routeIs('website.home'))
        <div id="menu-preloader" class="menu-preloader flex flex-col justify-between p-6 sm:p-10 md:p-14 select-none" aria-hidden="true">
            <!-- Subtle Architectural Hairline Grid -->
            <div class="absolute inset-0 pointer-events-none flex justify-between px-6 md:px-14 overflow-hidden opacity-15">
                @for($i = 0; $i < 7; $i++)
                    <div class="w-px h-full {{ $i % 2 === 0 ? 'bg-[#C9A050]/45' : 'bg-white/20' }}"></div>
                @endfor
            </div>

            <div class="relative z-10 flex justify-between items-center text-[11px] uppercase tracking-[0.26em] text-[#9CB4AE]">
                <span class="font-display text-[#F5F2EA] font-semibold">MENU</span>
                <span>Colombo, Sri Lanka</span>
            </div>

            <div class="relative z-10 flex flex-col items-center justify-center text-center gap-5">
                <img src="{{ asset('images/logo-clean.svg') }}" alt="MENU" class="h-12 sm:h-14 w-auto opacity-95" onerror="this.style.display='none'">
                <span class="font-display text-4xl sm:text-6xl md:text-7xl font-semibold tracking-[0.28em] text-[#F5F2EA] pl-[0.28em]">MENU</span>
                <p class="text-[11px] sm:text-xs uppercase tracking-[0.3em] text-[#C9A050]">Crafted Flavours · Authentic Hospitality</p>
                <div class="w-48 sm:w-64 bg-white/10 h-[1.5px] rounded-full overflow-hidden mt-2">
                    <div data-progress-bar class="h-full w-full origin-left bg-gradient-to-r from-[#A67E32] via-[#C9A050] to-[#F2DCAA] will-change-transform" style="transform: scaleX(0);"></div>
                </div>
            </div>

            <div class="relative z-10 flex justify-between items-center text-[10px] sm:text-[11px] uppercase tracking-[0.22em] text-[#7C9690] border-t border-white/10 pt-4">
                <span>Sri Lankan Gastronomy</span>
                <span>menusrilanka.com</span>
            </div>
        </div>
    @else
        <div id="menu-page-veil" class="menu-page-veil" aria-hidden="true">
            <div class="flex flex-col items-center gap-3">
                <img src="{{ asset('images/logo-clean.svg') }}" alt="MENU" class="h-9 w-auto opacity-95" onerror="this.style.display='none'">
                <span class="font-display text-sm font-semibold tracking-[0.3em] uppercase text-[#C9A050] pl-[0.3em]">MENU</span>
            </div>
        </div>
    @endif

    <!-- Flash Toast Notification -->
    @if(session('website_success'))
        <div x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 6000)"
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="fixed top-24 right-4 sm:right-8 z-[9970] max-w-md w-[calc(100%-2rem)] menu-glass rounded-2xl p-4 sm:p-5 border border-[#C9A050]/40 shadow-2xl">
            <div class="flex items-start gap-3.5">
                <div class="w-9 h-9 rounded-full bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] uppercase tracking-[0.2em] text-[#C9A050] font-semibold">MENU Concierge</p>
                    <p class="text-sm text-[#F5F2EA] mt-1 leading-relaxed">{{ session('website_success') }}</p>
                </div>
                <button type="button" @click="show = false" class="text-[#9CB4AE] hover:text-white transition-colors p-1.5 cursor-pointer" aria-label="Close notification">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <!-- Navigation Header -->
    <x-website.nav />

    <!-- Main Page Canvas -->
    <main class="flex-grow flex flex-col {{ request()->routeIs('website.home') ? '' : 'pt-20 sm:pt-24' }}">
        @yield('content')
    </main>

    <!-- Brand Footer -->
    <x-website.footer />

    @stack('scripts')
</body>
</html>
