<div x-data="{ menuOpen: false }"
     @keydown.escape.window="menuOpen = false">

    <!-- Smart Floating Glassmorphic Navbar -->
    <header id="website-nav"
            class="fixed top-0 inset-x-0 z-50 border-b border-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">

            <!-- Brand Mark -->
            <a href="{{ route('website.home') }}" class="flex items-center gap-3 group shrink-0" aria-label="MENU Home">
                <img src="{{ asset('images/logo-clean.svg') }}"
                     alt="MENU Logo"
                     class="h-8 sm:h-9 w-auto transition-transform duration-300 group-hover:scale-105"
                     onerror="this.style.display='none'">
                <div class="flex flex-col">
                    <span class="font-display text-lg sm:text-xl font-bold tracking-[0.22em] text-[#F5F2EA] leading-none">MENU</span>
                    <span class="text-[9px] uppercase tracking-[0.26em] text-[#C9A050] mt-1">Sri Lanka</span>
                </div>
            </a>

            <!-- Desktop Navigation Links (Clean Single-Line) -->
            <nav class="hidden lg:flex items-center gap-1" aria-label="Primary Navigation">
                @php
                    $navLinks = [
                        ['route' => 'website.home', 'label' => 'Home'],
                        ['route' => 'website.menu', 'label' => 'Menu'],
                        ['route' => 'website.meal-plans', 'label' => 'Meal Plans'],
                        ['route' => 'website.catering', 'label' => 'Catering'],
                        ['route' => 'website.about', 'label' => 'About'],
                        ['route' => 'website.contact', 'label' => 'Contact'],
                    ];
                @endphp
                @foreach($navLinks as $link)
                    @php $active = request()->routeIs($link['route']); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="relative px-3.5 xl:px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-[0.14em] whitespace-nowrap transition-colors duration-200 {{ $active ? 'text-[#C9A050]' : 'text-[#D6E2DF] hover:text-[#F5F2EA]' }}">
                        <span>{{ $link['label'] }}</span>
                        @if($active)
                            <span class="absolute bottom-0.5 left-1/2 -translate-x-1/2 w-5 h-[1.5px] rounded-full bg-[#C9A050]"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                @auth
                    <a href="{{ auth()->user()->role === 'POS' ? route('pos.index') : route('dashboard') }}"
                       class="hidden xl:inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 hover:bg-white/10 border border-[#C9A050]/35 text-[11px] font-semibold uppercase tracking-wider text-[#E6C988] whitespace-nowrap transition-all">
                        <span>{{ auth()->user()->role === 'POS' ? 'POS Terminal' : 'Admin Panel' }}</span>
                    </a>
                @endauth

                <a href="{{ route('website.contact', ['topic' => 'catering']) }}"
                   class="menu-magnetic hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] hover:brightness-110 text-[#051411] text-xs font-bold uppercase tracking-[0.14em] whitespace-nowrap shadow-[0_8px_24px_rgba(201,160,80,0.28)] transition-all min-h-[44px]">
                    <span>Reserve / Inquire</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>

                <!-- Mobile & Tablet Navigation Drawer Toggle (Hidden on Desktop lg+) -->
                <button type="button"
                        @click="menuOpen = !menuOpen"
                        :aria-expanded="menuOpen"
                        aria-label="Toggle navigation menu"
                        class="lg:hidden inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-full bg-white/[0.06] hover:bg-white/[0.12] border border-white/15 text-[#F5F2EA] text-xs uppercase tracking-widest transition-all cursor-pointer min-w-[44px] min-h-[44px]">
                    <span class="hidden sm:inline" x-text="menuOpen ? 'Close' : 'Menu'">Menu</span>
                    <div class="w-5 flex flex-col gap-1.5">
                        <span class="h-[1.5px] bg-[#C9A050] transition-transform duration-300" :class="menuOpen ? 'rotate-45 translate-y-[3.75px]' : ''"></span>
                        <span class="h-[1.5px] bg-[#F5F2EA] transition-transform duration-300" :class="menuOpen ? '-rotate-45 -translate-y-[3.75px]' : ''"></span>
                    </div>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile & Tablet Fullscreen Navigation Overlay -->
    <div x-show="menuOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-400"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-250"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="fixed inset-0 z-[60] bg-[#051411]/98 backdrop-blur-2xl flex flex-col justify-between p-6 sm:p-10 overflow-y-auto">

        <!-- Drawer Top Bar -->
        <div class="relative z-10 flex items-center justify-between border-b border-white/10 pb-5">
            <a href="{{ route('website.home') }}" @click="menuOpen = false" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-clean.svg') }}" alt="MENU" class="h-8 w-auto" onerror="this.style.display='none'">
                <span class="font-display text-xl font-bold tracking-[0.22em] text-[#F5F2EA]">MENU</span>
            </a>
            <button type="button"
                    @click="menuOpen = false"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full border border-[#C9A050]/40 text-xs uppercase tracking-widest text-[#C9A050] hover:bg-[#C9A050] hover:text-[#051411] transition-colors cursor-pointer min-h-[44px]">
                <span>Close</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Clean Editorial Mobile Links -->
        <div class="relative z-10 w-full max-w-2xl mx-auto py-8 flex flex-col space-y-2">
            @php
                $drawerLinks = [
                    ['route' => 'website.home', 'label' => 'Home'],
                    ['route' => 'website.menu', 'label' => 'Culinary Menu'],
                    ['route' => 'website.meal-plans', 'label' => 'Meal Plans'],
                    ['route' => 'website.catering', 'label' => 'Events & Catering'],
                    ['route' => 'website.about', 'label' => 'About Us'],
                    ['route' => 'website.faq', 'label' => 'FAQ'],
                    ['route' => 'website.contact', 'label' => 'Contact Us'],
                ];
            @endphp
            @foreach($drawerLinks as $item)
                <a href="{{ route($item['route']) }}"
                   @click="menuOpen = false"
                   class="group flex items-center justify-between py-3 border-b border-white/[0.07] hover:border-[#C9A050]/40 transition-colors">
                    <span class="font-display text-2xl sm:text-3xl font-semibold text-[#F5F2EA] group-hover:text-[#C9A050] transition-colors">
                        {{ $item['label'] }}
                    </span>
                    <svg class="w-4 h-4 text-[#C9A050]/60 group-hover:text-[#C9A050] group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            @endforeach

            <div class="pt-6">
                <a href="{{ route('website.contact', ['topic' => 'catering']) }}"
                   @click="menuOpen = false"
                   class="w-full inline-flex items-center justify-center gap-2 py-4 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] text-[#051411] font-extrabold text-xs uppercase tracking-[0.14em]">
                    <span>Reserve / Inquire</span>
                </a>
            </div>
        </div>

        <!-- Drawer Bottom Legal & Portal -->
        <div class="relative z-10 flex flex-wrap justify-between items-center gap-3 text-xs text-[#9CB4AE] border-t border-white/10 pt-5">
            <div class="flex items-center gap-4">
                <a href="{{ route('terms') }}" @click="menuOpen = false" class="hover:text-[#C9A050] transition-colors">Terms</a>
                <a href="{{ route('privacy') }}" @click="menuOpen = false" class="hover:text-[#C9A050] transition-colors">Privacy</a>
                @auth
                    <a href="{{ auth()->user()->role === 'POS' ? route('pos.index') : route('dashboard') }}" class="text-[#C9A050] font-semibold">
                        {{ auth()->user()->role === 'POS' ? 'POS Terminal' : 'Admin Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-[#C9A050] transition-colors">Staff Portal</a>
                @endauth
            </div>
            <span class="text-[#7C9690]">hello@menusrilanka.com</span>
        </div>
    </div>
</div>
