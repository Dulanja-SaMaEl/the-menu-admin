@extends('layouts.website')

@section('title', 'About MENU — Our Culinary Heritage & Craft')
@section('meta_description', 'Discover the story behind MENU (Secret Menu Private Limited): elevating authentic Sri Lankan gastronomy through fresh daily prep, smart subscriptions, and warm hospitality.')

@section('content')
<div class="pb-24">

    <!-- Editorial Header -->
    <section class="pt-12 sm:pt-16 pb-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="max-w-3xl space-y-6">
            <span data-reveal="fade-up" class="text-[11px] font-mono uppercase tracking-ultra text-[#C9A050] block">OUR STORY &amp; PHILOSOPHY</span>
            <h1 data-reveal="split-mask" data-delay="70" class="font-display text-4xl sm:text-6xl font-bold text-[#F5F2EA] leading-[1.04]">
                Honouring Tradition.<br><span class="text-gold-gradient">Engineered for Today.</span>
            </h1>
            <p data-reveal="fade-up" data-delay="130" class="text-base sm:text-lg text-[#C4D3CF] leading-relaxed font-light">
                Born in Sri Lanka under <strong class="text-[#F5F2EA]">Secret Menu Private Limited</strong>, <strong class="text-[#C9A050]">MENU</strong> was created to solve a timeless modern dilemma: why should busy workdays or large gatherings ever mean settling for compromises in flavour, hygiene, or warmth?
            </p>
        </div>

        <div data-reveal="line-wipe" class="h-px w-full bg-gradient-to-r from-[#C9A050]/50 via-white/15 to-transparent my-14"></div>

        <!-- 2-Column Manifesto -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <div class="lg:col-span-6 space-y-5" data-reveal="fade-right">
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#F5F2EA]">From Dawn Spice Roasting to Your Table</h2>
                <p class="text-sm sm:text-base text-[#9CB4AE] leading-relaxed">
                    True Sri Lankan cuisine cannot be rushed. Every curry begins with whole Ceylon spices roasted in-house in small batches, paired with fresh coconut milk pressed daily and locally sourced produce delivered to our central kitchen before sunrise.
                </p>
                <p class="text-sm sm:text-base text-[#9CB4AE] leading-relaxed">
                    By uniting culinary artisans with real-time kitchen orchestration, smart mobile subscription software, and a disciplined delivery fleet, MENU guarantees that whether you visit our buffet counter or unbox a scheduled workplace lunch, every bite tastes unmistakably freshly cooked.
                </p>
            </div>

            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-5" data-reveal="fade-left" data-delay="100">
                <div class="menu-glass rounded-3xl p-6 space-y-2.5">
                    <span class="text-xs font-mono text-[#C9A050] font-bold">01 · KITCHEN</span>
                    <h3 class="font-display text-xl font-bold text-[#F5F2EA]">Centralized Culinary Facility</h3>
                    <p class="text-xs text-[#9CB4AE] leading-relaxed">Strict commercial hygiene protocols, temperature-controlled prep zones, and dedicated batch consistency.</p>
                </div>
                <div class="menu-glass rounded-3xl p-6 space-y-2.5">
                    <span class="text-xs font-mono text-[#C9A050] font-bold">02 · COUNTER</span>
                    <h3 class="font-display text-xl font-bold text-[#F5F2EA]">Daily Buffet &amp; POS</h3>
                    <p class="text-xs text-[#9CB4AE] leading-relaxed">Fast, welcoming walk-in dining and takeaway service with transparent pricing and complimentary meal packing.</p>
                </div>
                <div class="menu-glass rounded-3xl p-6 space-y-2.5">
                    <span class="text-xs font-mono text-[#C9A050] font-bold">03 · LOGISTICS</span>
                    <h3 class="font-display text-xl font-bold text-[#F5F2EA]">In-House Fleet</h3>
                    <p class="text-xs text-[#9CB4AE] leading-relaxed">Dedicated MENU riders trained in insulated food handling and punctual Colombo workplace routing.</p>
                </div>
                <div class="menu-glass rounded-3xl p-6 space-y-2.5">
                    <span class="text-xs font-mono text-[#C9A050] font-bold">04 · INTEGRITY</span>
                    <h3 class="font-display text-xl font-bold text-[#F5F2EA]">Honest Ingredients</h3>
                    <p class="text-xs text-[#9CB4AE] leading-relaxed">Zero artificial colourings or shortcuts — just honest Sri Lankan flavours, clear allergen info, and generous portions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Visual Showcase Banner (Using Frame from Scene 3) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-8">
        <div data-reveal="curtain-expand" class="relative rounded-[2.25rem] overflow-hidden border border-[#C9A050]/25 aspect-[21/9] min-h-[280px] flex items-end">
            <img src="{{ asset('website/frames/journey/frame_080.webp') }}" alt="MENU Sri Lankan culinary spread" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-[#051411] via-[#051411]/45 to-transparent"></div>
            <div class="relative z-10 p-8 sm:p-12 flex flex-col sm:flex-row sm:items-end justify-between gap-6 w-full">
                <div>
                    <span class="text-[10px] font-mono uppercase tracking-ultra text-[#C9A050]">CRAFTED IN SRI LANKA</span>
                    <h2 class="font-display text-2xl sm:text-4xl font-bold text-[#F5F2EA] mt-1">Authentic Hospitality, Every Single Day.</h2>
                </div>
                <a href="{{ route('website.contact') }}" class="menu-magnetic px-7 py-3.5 rounded-full bg-[#C9A050] text-[#051411] text-xs font-extrabold uppercase tracking-wider shrink-0 w-max">
                    Connect With Us →
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
