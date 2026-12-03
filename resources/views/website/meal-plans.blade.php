@extends('layouts.website')

@section('title', 'Workplace Meal Plans & Subscriptions — MENU Sri Lanka')
@section('meta_description', 'Automate your daily Sri Lankan office meals with MENU 20-meal smart subscriptions. Freshly prepared in our central kitchen, delivered straight to your workplace.')

@section('content')
<div class="pb-24">

    <!-- Hero -->
    <section class="pt-12 sm:pt-16 pb-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <span data-reveal="fade-up" class="text-[11px] font-mono uppercase tracking-ultra text-[#C9A050] block">SMART WORKPLACE SUBSCRIPTIONS</span>
                <h1 data-reveal="split-mask" data-delay="70" class="font-display text-4xl sm:text-6xl font-bold text-[#F5F2EA] leading-[1.03]">
                    20 Days of <span class="text-gold-gradient">Effortless Dining.</span>
                </h1>
                <p data-reveal="fade-up" data-delay="130" class="text-sm sm:text-base text-[#B8C7C3] leading-relaxed">
                    Designed for busy professionals and corporate teams across Colombo. Subscribe once via the MENU mobile app, customize your daily Sri Lankan breakfast, lunch, or dinner lineup, and let our dedicated fleet handle the rest.
                </p>
                <div data-reveal="fade-up" data-delay="190" class="flex flex-wrap gap-3.5 pt-2">
                    <a href="{{ route('website.contact', ['topic' => 'subscriptions']) }}"
                       class="menu-magnetic inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] text-[#051411] font-extrabold text-xs uppercase tracking-[0.14em] shadow-lg">
                        <span>Enroll Yourself or Team</span>
                        <span>→</span>
                    </a>
                    <a href="{{ route('terms') }}"
                       class="menu-magnetic inline-flex items-center gap-2 px-7 py-3.5 rounded-full border border-white/20 hover:border-[#C9A050]/55 text-[#F5F2EA] text-xs font-mono uppercase tracking-widest transition-colors">
                        <span>Subscription Terms</span>
                    </a>
                </div>
            </div>

            <!-- Full 1080p Scroll-Scrubbed Gourmet Box -->
            <div class="lg:col-span-6" data-reveal="curtain-expand" data-delay="120">
                <div data-box-scrub data-video-src="{{ asset('website/videos/box-1080p.mp4') }}" class="relative aspect-[16/10] w-full rounded-3xl sm:rounded-[2rem] overflow-hidden border border-[#C9A050]/30 shadow-[0_30px_80px_rgba(0,0,0,0.75)] bg-[#051411]">
                    <img data-box-poster src="{{ asset('website/videos/box-poster.webp') }}" alt="MENU Insulated Gourmet Meal Vessel" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-300 z-10">
                    <video muted playsinline preload="none" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-300 z-0"></video>
                    <div class="absolute inset-0 pointer-events-none z-20" style="background: radial-gradient(circle at center, transparent 58%, rgba(5,20,17,0.58) 100%);"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- How the 20-Meal Model Works -->
    <section class="py-20 bg-[#071C18]/70 border-y border-white/[0.06]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-14">
                <span data-reveal="fade-up" class="text-[11px] font-mono uppercase tracking-ultra text-[#C9A050] block mb-2.5">HOW IT WORKS</span>
                <h2 data-reveal="split-mask" data-delay="80" class="font-display text-3xl sm:text-4xl font-bold text-[#F5F2EA]">
                    Precision Nutrition Meets <span class="text-gold-gradient">Full Transparency</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $steps = [
                        ['num' => '01', 'title' => '20-Meal Commitment', 'desc' => 'Baseline 20-meal plan across 20 working days so our kitchen sources peak-fresh seasonal produce in exact quantities with zero waste.'],
                        ['num' => '02', 'title' => 'Daily App Control', 'desc' => 'View upcoming Sri Lankan menus in the MENU mobile app, swap preferred dishes, or pause individual delivery dates ahead of cut-off.'],
                        ['num' => '03', 'title' => 'Direct Workplace Fleet', 'desc' => 'Meals leave our centralized facility in thermal-sealed eco-packaging and arrive right on time at your office reception or desk.'],
                        ['num' => '04', 'title' => '3-Day Renewal Notice', 'desc' => 'Receive an automated alert and email 3 full days before your next 20-day cycle renews — modify, switch, or cancel with zero surprises.'],
                    ];
                @endphp
                @foreach($steps as $i => $s)
                    <div data-reveal="card-lift" data-delay="{{ $i * 90 }}" class="menu-glass rounded-3xl p-7 flex flex-col justify-between">
                        <div>
                            <span class="font-display text-4xl font-bold text-[#C9A050]/45 block mb-4">{{ $s['num'] }}</span>
                            <h3 class="font-display text-xl font-bold text-[#F5F2EA]">{{ $s['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-[#9CB4AE] mt-3 leading-relaxed">{{ $s['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Corporate & Individual Plans -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div data-reveal="fade-right" class="menu-shimmer-card menu-glass rounded-3xl p-8 sm:p-10 space-y-6">
                <span class="text-[10px] font-mono uppercase tracking-ultra text-[#C9A050]">INDIVIDUAL SUBSCRIBER</span>
                <h3 class="font-display text-3xl font-bold text-[#F5F2EA]">Personal Workplace Plan</h3>
                <p class="text-sm text-[#B8C7C3] leading-relaxed">
                    Ideal for executives, engineers, doctors, and creatives who refuse to compromise on authentic home-style Sri Lankan lunches during busy weekdays.
                </p>
                <ul class="space-y-3 text-sm text-[#D6E2DF] pt-2">
                    <li class="flex items-center gap-3"><span class="text-[#C9A050]">✦</span> 20 curated meals over a 20-day cycle</li>
                    <li class="flex items-center gap-3"><span class="text-[#C9A050]">✦</span> Breakfast, Lunch, or Dinner slot selection</li>
                    <li class="flex items-center gap-3"><span class="text-[#C9A050]">✦</span> App-based meal swapping &amp; pause calendar</li>
                    <li class="flex items-center gap-3"><span class="text-[#C9A050]">✦</span> Priority Colombo workplace doorstep dispatch</li>
                </ul>
                <div class="pt-4">
                    <a href="{{ route('website.contact', ['topic' => 'subscriptions']) }}" class="menu-magnetic inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#C9A050] text-[#051411] text-xs font-extrabold uppercase tracking-wider">
                        <span>Request App Onboarding →</span>
                    </a>
                </div>
            </div>

            <div data-reveal="fade-left" data-delay="120" class="menu-shimmer-card menu-glass rounded-3xl p-8 sm:p-10 space-y-6 border-[#C9A050]/40">
                <span class="text-[10px] font-mono uppercase tracking-ultra text-[#C9A050]">ENTERPRISE &amp; TEAMS</span>
                <h3 class="font-display text-3xl font-bold text-[#F5F2EA]">Corporate Office Program</h3>
                <p class="text-sm text-[#B8C7C3] leading-relaxed">
                    Elevate workplace morale with consolidated billing, dedicated account coordination, and synchronized hot meal drops for teams of 10 to 250+.
                </p>
                <ul class="space-y-3 text-sm text-[#D6E2DF] pt-2">
                    <li class="flex items-center gap-3"><span class="text-[#C9A050]">✦</span> Custom weekly menu rotations &amp; dietary tags</li>
                    <li class="flex items-center gap-3"><span class="text-[#C9A050]">✦</span> Consolidated monthly corporate invoicing</li>
                    <li class="flex items-center gap-3"><span class="text-[#C9A050]">✦</span> Dedicated fleet route &amp; punctual drop window</li>
                    <li class="flex items-center gap-3"><span class="text-[#C9A050]">✦</span> Optional boardroom catering &amp; beverage add-ons</li>
                </ul>
                <div class="pt-4">
                    <a href="{{ route('website.contact', ['topic' => 'subscriptions']) }}" class="menu-magnetic inline-flex items-center gap-2 px-7 py-3.5 rounded-full border border-[#C9A050] text-[#E6C988] hover:bg-[#C9A050] hover:text-[#051411] text-xs font-extrabold uppercase tracking-wider transition-colors">
                        <span>Book Corporate Tasting →</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
