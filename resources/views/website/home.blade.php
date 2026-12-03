@extends('layouts.website')

@section('title', 'MENU — Crafted Flavours • Authentic Sri Lankan Hospitality')
@section('meta_description', 'Experience MENU: elevated Sri Lankan gastronomy, daily gourmet buffet counter, 20-day workplace meal subscriptions, and bespoke luxury catering in Sri Lanka.')

@section('content')

{{-- =========================================================================
     PINNED 3D CULINARY JOURNEY (SCENES 1 -> 2 -> 3)
     Pure uninterrupted cinematic canvas — zero AI HUDs or synthetic telemetry
     ========================================================================= --}}
<section id="menu-3d-stage"
         data-video-src="{{ asset('website/videos/journey-1080p.mp4') }}"
         class="relative w-full min-h-[100dvh] h-[100dvh] overflow-hidden bg-[#051411] select-none">

    <!-- Full 1920x1080 Hardware-Decoded GPU Video Stage + 0ms Quality-92 Instant Poster -->
    <div id="menu-3d-canvas-wrap" class="absolute inset-0 w-full h-full will-change-transform pointer-events-none z-0">
        <img id="menu-3d-poster-fallback"
             src="{{ asset('website/videos/journey-poster.webp') }}"
             alt="MENU Signature Sri Lankan Curry Bowl"
             class="absolute inset-0 w-full h-full object-cover object-center transition-opacity duration-300 z-10"
             fetchpriority="high">
        <video id="menu-3d-video"
               muted
               playsinline
               preload="none"
               class="absolute inset-0 w-full h-full object-cover object-center opacity-0 transition-opacity duration-300 z-0"></video>
    </div>

    <!-- Soft Obsidian Vignettes for Editorial Legibility -->
    <div class="absolute inset-0 pointer-events-none z-10"
         style="background: radial-gradient(circle at 64% 48%, rgba(5,20,17,0.06) 0%, rgba(5,20,17,0.52) 55%, rgba(5,20,17,0.92) 100%);"></div>
    <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-[#051411]/85 via-[#051411]/35 to-transparent pointer-events-none z-10"></div>
    <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-[#051411] via-[#051411]/60 to-transparent pointer-events-none z-10"></div>

    <!-- HERO ARRIVAL -->
    <div id="menu-beat-0" class="absolute inset-0 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center pointer-events-none z-30 pt-20 pb-10">
        <div class="max-w-xl lg:max-w-2xl space-y-5 sm:space-y-6 pointer-events-auto">
            <p class="text-[11px] sm:text-xs uppercase tracking-[0.28em] text-[#E6C988] font-medium">
                Sri Lankan Gastronomy · Colombo
            </p>

            <h1 class="font-display text-[clamp(2.4rem,6vw,5.4rem)] font-bold tracking-tight leading-[0.96] text-[#F5F2EA]">
                CRAFTED<br>
                <span class="text-gold-gradient">FLAVOURS.</span>
            </h1>

            <p class="text-[#D4E0DD] text-sm sm:text-base lg:text-lg font-light leading-relaxed max-w-lg">
                Authentic Sri Lankan culinary heritage elevated for modern dining — from our daily gourmet counter and 20-day workplace meal subscriptions to bespoke candlelit catering.
            </p>

            <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-2">
                <a href="{{ route('website.menu') }}"
                   class="menu-magnetic inline-flex items-center justify-center gap-2.5 px-7 sm:px-8 py-3.5 sm:py-4 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] hover:brightness-110 text-[#051411] font-bold text-xs sm:text-sm tracking-[0.12em] uppercase shadow-[0_12px_32px_rgba(201,160,80,0.32)] transition-all min-h-[48px]">
                    <span>Explore Menu</span>
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>

                <a href="{{ route('website.meal-plans') }}"
                   class="menu-magnetic inline-flex items-center justify-center gap-2 px-7 sm:px-8 py-3.5 sm:py-4 rounded-full bg-white/[0.08] hover:bg-white/[0.15] text-[#F5F2EA] font-semibold text-xs sm:text-sm tracking-[0.12em] uppercase border border-white/25 hover:border-[#C9A050]/60 backdrop-blur-md transition-all min-h-[48px]">
                    <span>Meal Plans</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ACT I: THE HERITAGE BOWL -->
    <div id="menu-beat-1" class="absolute bottom-5 sm:bottom-10 lg:bottom-12 inset-x-4 sm:inset-x-6 lg:inset-x-auto lg:left-10 xl:left-16 max-w-sm xl:max-w-md menu-glass p-5 sm:p-7 rounded-3xl z-30 opacity-0">
        <span class="text-[10px] uppercase tracking-[0.26em] text-[#C9A050] font-semibold block mb-2">Daily Kitchen Craft</span>
        <h2 class="font-display text-xl sm:text-2xl lg:text-3xl font-bold text-[#F5F2EA] tracking-tight mb-2.5">The Heritage Bowl</h2>
        <p class="text-xs sm:text-sm text-[#C4D3CF] leading-relaxed font-light">
            Fragrant steamed samba rice, slow-simmered spiced chicken curry, creamy parippu, and fresh seasonal mallums prepared before dawn every morning.
        </p>
        <div class="mt-4 pt-3.5 border-t border-white/10 grid grid-cols-2 gap-4 text-[11px]">
            <div>
                <span class="block text-[#8BA39E] uppercase text-[10px] tracking-wider">Prepared Daily</span>
                <span class="text-[#F5F2EA] font-semibold mt-0.5 block">From 05:00 AM</span>
            </div>
            <div>
                <span class="block text-[#8BA39E] uppercase text-[10px] tracking-wider">Ingredients</span>
                <span class="text-[#C9A050] font-semibold mt-0.5 block">Zero Preservatives</span>
            </div>
        </div>
    </div>

    <!-- ACT II: CEYLON SPICE CRAFT -->
    <div id="menu-beat-2" class="absolute bottom-5 sm:bottom-10 lg:bottom-12 inset-x-4 sm:inset-x-6 lg:inset-x-auto lg:left-10 xl:left-16 max-w-sm xl:max-w-md menu-glass p-5 sm:p-7 rounded-3xl z-30 opacity-0">
        <span class="text-[10px] uppercase tracking-[0.26em] text-[#C9A050] font-semibold block mb-2">Pure Botanicals</span>
        <h2 class="font-display text-xl sm:text-2xl lg:text-3xl font-bold text-[#F5F2EA] tracking-tight mb-2.5">Ceylon Spice Craft</h2>
        <p class="text-xs sm:text-sm text-[#C4D3CF] leading-relaxed font-light">
            Ceylon cinnamon quills, green cardamom pods, wild black peppercorns, curry leaves, and fresh coconut milk roasted in small batches for unmistakable aroma.
        </p>
        <div class="mt-4 pt-3.5 border-t border-white/10 grid grid-cols-2 gap-4 text-[11px]">
            <div>
                <span class="block text-[#8BA39E] uppercase text-[10px] tracking-wider">Roasting</span>
                <span class="text-[#F5F2EA] font-semibold mt-0.5 block">Small Batch In-House</span>
            </div>
            <div>
                <span class="block text-[#8BA39E] uppercase text-[10px] tracking-wider">Sourcing</span>
                <span class="text-[#C9A050] font-semibold mt-0.5 block">100% Ceylon Harvest</span>
            </div>
        </div>
    </div>

    <!-- ACT III: THE SIGNATURE SPREAD -->
    <div id="menu-beat-3" class="absolute bottom-5 sm:bottom-10 lg:bottom-12 inset-x-4 sm:inset-x-6 lg:inset-x-auto lg:left-10 xl:left-16 max-w-sm xl:max-w-md menu-glass p-5 sm:p-7 rounded-3xl border border-[#C9A050]/40 z-30 opacity-0">
        <span class="text-[10px] uppercase tracking-[0.26em] text-[#C9A050] font-semibold block mb-2">From Dawn to Dusk</span>
        <h2 class="font-display text-xl sm:text-2xl lg:text-3xl font-bold text-[#F5F2EA] tracking-tight mb-2.5">Curated For Every Table</h2>
        <p class="text-xs sm:text-sm text-[#C4D3CF] leading-relaxed font-light mb-5">
            Explore authentic Sri Lankan breakfasts, hearty lunch buffets, house beverages, and chef-crafted dinners served fresh every day.
        </p>
        <a href="{{ route('website.menu') }}"
           class="menu-magnetic w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] text-[#051411] font-bold text-xs uppercase tracking-[0.14em] shadow-lg transition-all min-h-[44px]">
            <span>View Full Menu</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>
</section>

{{-- =========================================================================
     EDITORIAL MARQUEE RIBBON
     ========================================================================= --}}
<div class="relative border-y border-[#C9A050]/15 bg-[#071C18] py-4 overflow-hidden select-none">
    <div class="menu-marquee-track flex items-center gap-12 text-[11px] sm:text-xs uppercase tracking-[0.26em] text-[#C4D3CF]">
        @for($loopIdx = 0; $loopIdx < 2; $loopIdx++)
            <div class="flex items-center gap-12 shrink-0">
                <span class="w-1 h-1 rounded-full bg-[#C9A050]"></span>
                <span>Daily Buffet Counter</span>
                <span class="w-1 h-1 rounded-full bg-[#C9A050]"></span>
                <span>Workplace Meal Subscriptions</span>
                <span class="w-1 h-1 rounded-full bg-[#C9A050]"></span>
                <span>Hand-Roasted Ceylon Spices</span>
                <span class="w-1 h-1 rounded-full bg-[#C9A050]"></span>
                <span>Bespoke Event Catering</span>
                <span class="w-1 h-1 rounded-full bg-[#C9A050]"></span>
                <span>Authentic Sri Lankan Hospitality</span>
            </div>
        @endfor
    </div>
</div>

{{-- =========================================================================
     THREE EXPRESSIONS OF MENU
     ========================================================================= --}}
<section class="relative py-20 sm:py-28 lg:py-32 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12 sm:mb-14">
        <div class="max-w-2xl">
            <span data-reveal="fade-up" class="text-[11px] uppercase tracking-[0.26em] text-[#C9A050] font-medium block mb-3">Our Services</span>
            <h2 data-reveal="split-mask" data-delay="70" class="font-display text-3xl sm:text-5xl font-bold text-[#F5F2EA] tracking-tight leading-[1.06]">
                Three Expressions of <span class="text-gold-gradient">Culinary Craft</span>
            </h2>
        </div>
        <p data-reveal="fade-up" data-delay="120" class="text-sm sm:text-base text-[#9CB4AE] max-w-md leading-relaxed">
            Whether dining at our counter, scheduling weekday office lunches, or hosting a private banquet — every dish reflects the same unhurried craft.
        </p>
    </div>

    <div data-reveal="line-wipe" class="h-px w-full bg-gradient-to-r from-[#C9A050]/45 via-white/10 to-transparent mb-10 sm:mb-12"></div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
        <article data-reveal="card-flip-left" data-delay="40"
                 class="menu-card-3d menu-shimmer-card menu-glass rounded-3xl p-7 sm:p-8 flex flex-col justify-between group">
            <div>
                <span class="text-[11px] uppercase tracking-[0.22em] text-[#C9A050] font-semibold block mb-4">Counter &amp; Dining</span>
                <h3 class="font-display text-2xl font-bold text-[#F5F2EA] group-hover:text-[#C9A050] transition-colors">Daily Buffet &amp; Takeaway</h3>
                <p class="text-sm text-[#9CB4AE] leading-relaxed mt-3">
                    Curated Sri Lankan breakfast, lunch, and dinner spreads paired with chilled house beverages — served fresh for dine-in guests and takeaway counters.
                </p>
            </div>
            <div class="pt-6 mt-8 border-t border-white/10 flex items-center justify-between">
                <span class="text-xs text-[#8BA39E]">Dine-In · Takeaway</span>
                <a href="{{ route('website.menu') }}" class="text-xs font-semibold uppercase tracking-wider text-[#C9A050] group-hover:translate-x-1 transition-transform">Explore →</a>
            </div>
        </article>

        <article data-reveal="card-lift" data-delay="130"
                 class="menu-card-3d menu-shimmer-card menu-glass rounded-3xl p-7 sm:p-8 flex flex-col justify-between group border-[#C9A050]/35">
            <div>
                <span class="text-[11px] uppercase tracking-[0.22em] text-[#C9A050] font-semibold block mb-4">Smart Subscriptions</span>
                <h3 class="font-display text-2xl font-bold text-[#F5F2EA] group-hover:text-[#C9A050] transition-colors">Workplace Meal Plans</h3>
                <p class="text-sm text-[#9CB4AE] leading-relaxed mt-3">
                    Seamless 20-meal cycles prepared in our centralized kitchen and delivered straight to your workplace. Swap dishes, pause days, and manage renewals effortlessly.
                </p>
            </div>
            <div class="pt-6 mt-8 border-t border-white/10 flex items-center justify-between">
                <span class="text-xs text-[#8BA39E]">Mobile App Managed</span>
                <a href="{{ route('website.meal-plans') }}" class="text-xs font-semibold uppercase tracking-wider text-[#C9A050] group-hover:translate-x-1 transition-transform">View Plans →</a>
            </div>
        </article>

        <article data-reveal="card-flip-right" data-delay="220"
                 class="menu-card-3d menu-shimmer-card menu-glass rounded-3xl p-7 sm:p-8 flex flex-col justify-between group">
            <div>
                <span class="text-[11px] uppercase tracking-[0.22em] text-[#C9A050] font-semibold block mb-4">Private &amp; Corporate</span>
                <h3 class="font-display text-2xl font-bold text-[#F5F2EA] group-hover:text-[#C9A050] transition-colors">Bespoke Banquets</h3>
                <p class="text-sm text-[#9CB4AE] leading-relaxed mt-3">
                    Elevated Sri Lankan and fusion spreads crafted for corporate summits, residence dinners, and milestone celebrations with attentive MENU hospitality.
                </p>
            </div>
            <div class="pt-6 mt-8 border-t border-white/10 flex items-center justify-between">
                <span class="text-xs text-[#8BA39E]">Tailored Events</span>
                <a href="{{ route('website.catering') }}" class="text-xs font-semibold uppercase tracking-wider text-[#C9A050] group-hover:translate-x-1 transition-transform">Inquire →</a>
            </div>
        </article>
    </div>
</section>

{{-- =========================================================================
     SCENE 4: INTERACTIVE SCROLL-SCRUBBED GOURMET MEAL BOX
     ========================================================================= --}}
<section class="relative py-20 sm:py-28 lg:py-32 bg-gradient-to-b from-[#051411] via-[#071D19] to-[#051411] border-y border-white/[0.06] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

        <div class="lg:col-span-5 space-y-5 sm:space-y-6">
            <span data-reveal="fade-up" class="text-[11px] uppercase tracking-[0.26em] text-[#C9A050] font-medium block">Workplace Meal Plans</span>
            <h2 data-reveal="split-mask" data-delay="70" class="font-display text-3xl sm:text-5xl font-bold text-[#F5F2EA] leading-[1.06]">
                Five-Star Dining.<br><span class="text-gold-gradient">Delivered Daily.</span>
            </h2>
            <p data-reveal="fade-up" data-delay="120" class="text-sm sm:text-base text-[#B8C7C3] leading-relaxed">
                Our signature insulated workplace meal vessel seals in warmth, aroma, and texture from our centralized Colombo kitchen straight to your office desk.
            </p>

            <div class="space-y-3.5 pt-1" data-reveal="fade-up" data-delay="170">
                <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/[0.07]">
                    <h4 class="text-sm font-bold text-[#F5F2EA]">20-Meal Seamless Cycle</h4>
                    <p class="text-xs text-[#9CB4AE] mt-1 leading-relaxed">Rotating authentic Sri Lankan menus crafted for effortless weekday dining.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/[0.07]">
                    <h4 class="text-sm font-bold text-[#F5F2EA]">Flexible Swaps &amp; Advance Renewal Notice</h4>
                    <p class="text-xs text-[#9CB4AE] mt-1 leading-relaxed">Swap upcoming dishes, pause travel days, and review renewals 3 days in advance through the MENU app.</p>
                </div>
            </div>

            <div class="pt-2" data-reveal="fade-up" data-delay="220">
                <a href="{{ route('website.meal-plans') }}"
                   class="menu-magnetic inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-[#C9A050] hover:bg-[#D9B468] text-[#051411] font-bold text-xs uppercase tracking-[0.14em] shadow-[0_12px_30px_rgba(201,160,80,0.28)] transition-all min-h-[48px]">
                    <span>Explore Meal Plans</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <!-- Clean Unobstructed Full 1080p Scroll-Scrubbed Gourmet Box -->
        <div class="lg:col-span-7" data-reveal="curtain-expand" data-delay="100">
            <div data-box-scrub data-video-src="{{ asset('website/videos/box-1080p.mp4') }}" class="relative aspect-[16/10] w-full rounded-3xl sm:rounded-[2rem] overflow-hidden border border-[#C9A050]/25 shadow-[0_28px_80px_rgba(0,0,0,0.72)] bg-[#051411]">
                <img data-box-poster src="{{ asset('website/videos/box-poster.webp') }}" alt="MENU Insulated Gourmet Meal Vessel" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-300 z-10">
                <video muted playsinline preload="none" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-300 z-0"></video>
                <div class="absolute inset-0 pointer-events-none z-20" style="background: radial-gradient(circle at center, transparent 58%, rgba(5,20,17,0.58) 100%);"></div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     LIVE SIGNATURE CREATIONS
     ========================================================================= --}}
@if($featuredDishes->isNotEmpty())
<section class="relative py-20 sm:py-28 lg:py-32 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 sm:mb-14">
        <div>
            <span data-reveal="fade-up" class="text-[11px] uppercase tracking-[0.26em] text-[#C9A050] font-medium block mb-3">From Our Kitchen</span>
            <h2 data-reveal="split-mask" data-delay="70" class="font-display text-3xl sm:text-5xl font-bold text-[#F5F2EA]">
                Signature <span class="text-gold-gradient">Creations</span>
            </h2>
        </div>
        <a href="{{ route('website.menu') }}"
           data-reveal="fade-up" data-delay="120"
           class="menu-magnetic inline-flex items-center gap-2 px-6 py-3 rounded-full border border-[#C9A050]/45 text-[#E6C988] hover:bg-[#C9A050] hover:text-[#051411] text-xs font-semibold uppercase tracking-widest transition-all w-max min-h-[44px]">
            <span>View Full Menu</span>
            <span>→</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
        @foreach($featuredDishes as $index => $dish)
            <article data-reveal="card-lift" data-delay="{{ ($index % 3) * 90 }}"
                     class="menu-card-3d menu-shimmer-card menu-glass rounded-3xl overflow-hidden flex flex-col group">
                <div class="relative aspect-[16/11] overflow-hidden bg-[#051411]">
                    <div class="w-full h-full menu-dish-mask">
                        <img src="{{ $dish->image_url }}"
                             alt="{{ $dish->name }}"
                             loading="lazy"
                             onerror="this.src='{{ asset('website/videos/spread-poster.webp') }}'"
                             class="menu-card-img w-full h-full object-cover scale-[1.08] group-hover:scale-[1.15] transition-transform duration-700">
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#051411] via-transparent to-transparent pointer-events-none"></div>
                    <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-[#051411]/85 backdrop-blur-md border border-[#C9A050]/30 text-[10px] font-semibold uppercase tracking-wider text-[#E6C988]">
                        {{ $dish->slot }}
                    </span>
                </div>

                <div class="p-6 flex flex-col flex-1 justify-between">
                    <div>
                        <h3 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA] group-hover:text-[#C9A050] transition-colors line-clamp-2">
                            {{ $dish->name }}
                        </h3>
                        <p class="text-xs text-[#9CB4AE] mt-2 leading-relaxed line-clamp-2">
                            {{ $dish->description ?: 'Crafted daily in our kitchen with freshly roasted Sri Lankan spices and premium ingredients.' }}
                        </p>
                    </div>

                    <div class="pt-5 mt-5 border-t border-white/10 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] text-[#8BA39E] block">{{ $dish->portion_size ?: '1 Portion' }}</span>
                            <span class="text-base sm:text-lg font-bold text-[#C9A050]">Rs. {{ number_format((float) $dish->price, 2) }}</span>
                        </div>
                        <a href="{{ route('website.menu') }}"
                           class="w-11 h-11 rounded-full bg-white/[0.06] group-hover:bg-[#C9A050] text-[#F5F2EA] group-hover:text-[#051411] border border-white/15 group-hover:border-[#C9A050] flex items-center justify-center transition-all"
                           aria-label="Explore {{ $dish->name }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- =========================================================================
     SCENE 5: BESPOKE EVENTS & CANDLELIT BANQUET CINEMA
     ========================================================================= --}}
<section class="relative py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div data-reveal="curtain-expand" class="relative rounded-3xl sm:rounded-[2.5rem] overflow-hidden border border-[#C9A050]/25 shadow-[0_30px_90px_rgba(0,0,0,0.7)] min-h-[440px] sm:min-h-[560px] flex items-end">
        <video data-ambient-video
               data-video-src="{{ asset('website/videos/banquet-loop.mp4') }}"
               muted
               loop
               playsinline
               preload="none"
               poster="{{ asset('website/videos/banquet-poster.webp') }}"
               class="absolute inset-0 w-full h-full object-cover">
        </video>

        <div class="absolute inset-0 bg-gradient-to-t from-[#051411] via-[#051411]/60 to-[#051411]/20"></div>

        <div class="relative z-10 w-full p-6 sm:p-12 lg:p-16 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-end">
            <div class="lg:col-span-7 space-y-3.5 sm:space-y-4">
                <span class="text-[11px] uppercase tracking-[0.26em] text-[#E6C988] font-medium block">Events &amp; Catering</span>
                <h2 class="font-display text-3xl sm:text-5xl font-bold text-[#F5F2EA] leading-[1.05]">
                    Candlelit Banquets &amp; <span class="text-gold-gradient">Private Events</span>
                </h2>
                <p class="text-sm sm:text-base text-[#D6E2DF] max-w-xl leading-relaxed font-light">
                    Host unforgettable corporate luncheons, intimate home dinners, or grand celebrations curated with bespoke spice profiles and attentive MENU hospitality.
                </p>
            </div>
            <div class="lg:col-span-5 flex lg:justify-end">
                <a href="{{ route('website.catering') }}"
                   class="menu-magnetic inline-flex items-center gap-3 px-8 py-4 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] text-[#051411] font-bold text-xs sm:text-sm uppercase tracking-[0.14em] shadow-[0_14px_40px_rgba(201,160,80,0.38)] transition-all min-h-[48px]">
                    <span>Plan Your Event</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     CLOSING NUMBERS & INVITATION
     ========================================================================= --}}
<section class="relative py-16 sm:py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-16 sm:mb-20">
        <div data-reveal="counter-pop" class="menu-glass-subtle rounded-3xl p-5 sm:p-8 text-center">
            <span data-counter-target="{{ $totalDishes }}" data-counter-suffix="+" class="font-display text-3xl sm:text-5xl font-bold text-gold-gradient block tabular-nums">{{ $totalDishes }}+</span>
            <span class="text-[11px] uppercase tracking-widest text-[#9CB4AE] mt-2 block">Curated Dishes</span>
        </div>
        <div data-reveal="counter-pop" data-delay="90" class="menu-glass-subtle rounded-3xl p-5 sm:p-8 text-center">
            <span data-counter-target="20" class="font-display text-3xl sm:text-5xl font-bold text-gold-gradient block tabular-nums">20</span>
            <span class="text-[11px] uppercase tracking-widest text-[#9CB4AE] mt-2 block">Day Meal Cycles</span>
        </div>
        <div data-reveal="counter-pop" data-delay="180" class="menu-glass-subtle rounded-3xl p-5 sm:p-8 text-center">
            <span data-counter-target="100" data-counter-suffix="%" class="font-display text-3xl sm:text-5xl font-bold text-gold-gradient block tabular-nums">100%</span>
            <span class="text-[11px] uppercase tracking-widest text-[#9CB4AE] mt-2 block">Fresh Daily Prep</span>
        </div>
        <div data-reveal="counter-pop" data-delay="270" class="menu-glass-subtle rounded-3xl p-5 sm:p-8 text-center">
            <span data-counter-target="4.9" data-counter-decimals="1" data-counter-suffix="★" class="font-display text-3xl sm:text-5xl font-bold text-gold-gradient block tabular-nums">4.9★</span>
            <span class="text-[11px] uppercase tracking-widest text-[#9CB4AE] mt-2 block">Guest Rating</span>
        </div>
    </div>

    <div data-reveal="blur-focus" class="text-center max-w-3xl mx-auto space-y-5 sm:space-y-6">
        <span class="text-[11px] uppercase tracking-[0.26em] text-[#C9A050] font-medium">Begin Your Experience</span>
        <h2 class="font-display text-3xl sm:text-5xl font-bold text-[#F5F2EA] leading-tight">
            Taste Authentic <span class="text-gold-gradient">MENU</span> Craftsmanship
        </h2>
        <p class="text-sm sm:text-base text-[#9CB4AE] max-w-xl mx-auto leading-relaxed">
            Visit our daily counter, enroll your office team in our 20-meal subscription program, or connect with our catering concierge today.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3.5 sm:gap-4 pt-2">
            <a href="{{ route('website.contact') }}"
               class="menu-magnetic inline-flex items-center gap-2.5 px-8 py-4 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] text-[#051411] font-bold text-xs sm:text-sm uppercase tracking-[0.14em] shadow-[0_12px_36px_rgba(201,160,80,0.32)] min-h-[48px]">
                <span>Contact Concierge</span>
                <span>→</span>
            </a>
            <a href="{{ route('website.about') }}"
               class="menu-magnetic inline-flex items-center gap-2 px-8 py-4 rounded-full border border-white/20 hover:border-[#C9A050]/60 text-[#F5F2EA] font-semibold text-xs sm:text-sm uppercase tracking-[0.14em] transition-colors min-h-[48px]">
                <span>Read Our Story</span>
            </a>
        </div>
    </div>
</section>

@endsection
