@extends('layouts.website')

@section('title', 'Bespoke Events & Luxury Catering — MENU Sri Lanka')
@section('meta_description', 'Host unforgettable corporate summits, intimate dinners, and candlelit Sri Lankan banquets with MENU bespoke catering services.')

@section('content')
<div class="pb-24">

    <!-- Full-Bleed Scene 5 Banquet Video Hero -->
    <section class="relative -mt-20 sm:-mt-24 min-h-[82dvh] flex items-end overflow-hidden border-b border-[#C9A050]/20">
        <video data-ambient-video
               autoplay
               muted
               loop
               playsinline
               preload="metadata"
               poster="{{ asset('website/videos/banquet-poster.webp') }}"
               class="absolute inset-0 w-full h-full object-cover">
            <source src="{{ asset('website/videos/banquet-loop.mp4') }}" type="video/mp4">
        </video>
        <div class="absolute inset-0 bg-gradient-to-t from-[#051411] via-[#051411]/65 to-[#051411]/40"></div>

        <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-36 pb-16 sm:pb-20">
            <div class="max-w-3xl space-y-5">
                <span data-reveal="fade-up" class="text-[11px] font-mono uppercase tracking-ultra text-[#E6C988] block">BESPOKE EVENTS &amp; BANQUETS</span>
                <h1 data-reveal="split-mask" data-delay="70" class="font-display text-4xl sm:text-6xl lg:text-7xl font-bold text-[#F5F2EA] leading-[1.0]">
                    Timeless <span class="text-gold-gradient">Hospitality</span> For Every Gathering.
                </h1>
                <p data-reveal="fade-up" data-delay="140" class="text-sm sm:text-lg text-[#D6E2DF] max-w-xl leading-relaxed font-light">
                    From candlelit executive board dinners to 300-guest milestone receptions, MENU brings heirloom Sri Lankan flavours, sculpted brass presentation, and attentive service directly to your venue.
                </p>
                <div data-reveal="fade-up" data-delay="210" class="pt-3">
                    <a href="{{ route('website.contact', ['topic' => 'catering']) }}"
                       class="menu-magnetic inline-flex items-center gap-3 px-8 py-4 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] text-[#051411] font-extrabold text-xs sm:text-sm uppercase tracking-[0.14em] shadow-[0_12px_36px_rgba(201,160,80,0.4)]">
                        <span>Request Custom Proposal</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Curated Event Tiers -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20">
        <div class="max-w-2xl mb-14">
            <span data-reveal="fade-up" class="text-[11px] font-mono uppercase tracking-ultra text-[#C9A050] block mb-2.5">CURATED EXPERIENCES</span>
            <h2 data-reveal="split-mask" data-delay="70" class="font-display text-3xl sm:text-5xl font-bold text-[#F5F2EA]">
                Tailored to Your <span class="text-gold-gradient">Occasion</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            @php
                $tiers = [
                    [
                        'tag' => '20 – 150 GUESTS',
                        'title' => 'Executive Corporate',
                        'desc' => 'Boardroom luncheons, leadership retreats, and product launches with punctual setup, refined chafing displays, and chilled artisanal refreshments.',
                        'features' => ['Curated Sri Lankan or Fusion Spread', 'Fresh Lime, Ginger Beer & Beverage Bar', 'Punctual Setup & Clean Breakdown'],
                    ],
                    [
                        'tag' => '15 – 80 GUESTS',
                        'title' => 'Private Residence Dinners',
                        'desc' => 'Intimate family celebrations, almsgivings, and anniversary evenings served with warm candlelit styling and heirloom clay & brass presentation.',
                        'features' => ['Bespoke Chef Consultation', 'Custom Spice Intensity & Dietary Care', 'Optional On-Site Hospitality Attendants'],
                    ],
                    [
                        'tag' => '100 – 500+ GUESTS',
                        'title' => 'Grand Celebrations',
                        'desc' => 'Full-scale banquets and gala evenings engineered with multi-station buffet architecture, live hopper or curry bars, and dedicated logistics.',
                        'features' => ['Multi-Course Heritage Banquet Menu', 'Dedicated Event & Fleet Coordinator', 'End-to-End Tableware & Staffing'],
                    ],
                ];
            @endphp
            @foreach($tiers as $idx => $tier)
                <article data-reveal="card-lift" data-delay="{{ $idx * 100 }}" class="menu-card-3d menu-shimmer-card menu-glass rounded-3xl p-8 flex flex-col justify-between">
                    <div>
                        <span class="text-[10px] font-mono uppercase tracking-ultra text-[#C9A050] block mb-3">{{ $tier['tag'] }}</span>
                        <h3 class="font-display text-2xl font-bold text-[#F5F2EA]">{{ $tier['title'] }}</h3>
                        <p class="text-sm text-[#9CB4AE] mt-3 leading-relaxed">{{ $tier['desc'] }}</p>
                        <ul class="space-y-2.5 mt-6 pt-5 border-t border-white/10 text-xs text-[#D6E2DF]">
                            @foreach($tier['features'] as $feat)
                                <li class="flex items-start gap-2.5"><span class="text-[#C9A050]">✦</span><span>{{ $feat }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="pt-7">
                        <a href="{{ route('website.contact', ['topic' => 'catering']) }}"
                           class="w-full inline-flex items-center justify-center py-3 rounded-full border border-[#C9A050]/45 text-[#E6C988] hover:bg-[#C9A050] hover:text-[#051411] text-xs font-mono font-bold uppercase tracking-widest transition-all">
                            Inquire For Date →
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>
@endsection
