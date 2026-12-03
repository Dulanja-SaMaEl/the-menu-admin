@extends('layouts.website')

@section('title', 'Frequently Asked Questions — MENU Sri Lanka')
@section('meta_description', 'Answers to common questions about MENU daily buffet counter, takeaway packaging, 20-day workplace meal subscriptions, allergens, and luxury catering.')

@section('content')
<div class="pb-24" x-data="{ openIndex: 0 }">
    <section class="pt-12 sm:pt-16 pb-12 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <span data-reveal="fade-up" class="text-[11px] font-mono uppercase tracking-ultra text-[#C9A050] block mb-3">HELP &amp; TRANSPARENCY</span>
        <h1 data-reveal="split-mask" data-delay="70" class="font-display text-4xl sm:text-6xl font-bold text-[#F5F2EA] leading-[1.04]">
            Frequently Asked <span class="text-gold-gradient">Questions</span>
        </h1>
        <p data-reveal="fade-up" data-delay="130" class="text-sm sm:text-base text-[#9CB4AE] mt-4 leading-relaxed">
            Everything you need to know about dining at our counter, workplace meal plans, packaging, and bespoke catering.
        </p>
        <div data-reveal="line-wipe" class="h-px w-full bg-gradient-to-r from-[#C9A050]/50 via-white/15 to-transparent mt-10"></div>
    </section>

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3.5">
        @php
            $faqs = [
                [
                    'q' => 'How does the 20-meal workplace subscription work?',
                    'a' => 'Our recurring subscription requires a baseline commitment of 20 meals over a 20-day period. Meals are freshly cooked daily at our centralized kitchen and dispatched directly to your workplace address across Colombo.',
                ],
                [
                    'q' => 'Can I swap meals or pause my subscription when I am out of office?',
                    'a' => 'Yes. You can swap an upcoming meal within the equivalent price tier up to 24 hours in advance. You can also place your account on hold for up to 3 days per cycle with at least 48 hours advance notice — the verified credit is automatically deducted from your next renewal invoice.',
                ],
                [
                    'q' => 'How does cycle renewal work? Will I be notified first?',
                    'a' => 'Yes — MENU sends an automatic system alert and email 3 full days before your current cycle renews. During this 3-day countdown window, you can modify your menu lineup, update preferences, or submit a cancellation cleanly before renewal billing.',
                ],
                [
                    'q' => 'Are polythene carry bags charged separately on takeaway counter orders?',
                    'a' => 'No — one standard polythene packing bag (valued at Rs. 5/-) is already included with your takeaway meal. Only additional extra carry bags requested beyond the meal bag are billed at Rs. 5.00 each.',
                ],
                [
                    'q' => 'What payment methods do you accept at the counter and via the mobile app?',
                    'a' => 'At our POS buffet counter we accept Cash, Card, and QR / Online payments. For mobile app subscriptions and corporate accounts, we support verified online payments and bank transfers.',
                ],
                [
                    'q' => 'How do you handle food allergens?',
                    'a' => 'Our commercial kitchen handles common allergens including nuts, dairy, soy, wheat, gluten, eggs, and shellfish. While we uphold strict sanitation standards, cross-contamination cannot be 100% eliminated. Please review full details in Section 6 of our Terms & Conditions.',
                ],
                [
                    'q' => 'How far in advance should I book MENU for bespoke event catering?',
                    'a' => 'For corporate luncheons and private dinners (15–80 guests), we recommend booking at least 5–7 days in advance. For grand banquets exceeding 100 guests, 2–4 weeks notice allows full menu tasting and bespoke styling coordination.',
                ],
            ];
        @endphp

        @foreach($faqs as $idx => $faq)
            <div data-reveal="fade-up" data-delay="{{ min($idx * 60, 300) }}"
                 class="menu-glass rounded-2xl overflow-hidden transition-colors"
                 :class="openIndex === {{ $idx }} ? 'border-[#C9A050]/45' : ''">
                <button type="button"
                        @click="openIndex = (openIndex === {{ $idx }} ? null : {{ $idx }})"
                        class="w-full px-6 py-5 flex items-center justify-between gap-4 text-left cursor-pointer">
                    <span class="font-display text-base sm:text-lg font-bold text-[#F5F2EA]">{{ $faq['q'] }}</span>
                    <span class="w-8 h-8 rounded-full bg-white/[0.06] border border-white/10 text-[#C9A050] flex items-center justify-center shrink-0 transition-transform duration-300"
                          :class="openIndex === {{ $idx }} ? 'rotate-45 bg-[#C9A050] text-[#051411]' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 4v16m8-8H4"/></svg>
                    </span>
                </button>
                <div x-show="openIndex === {{ $idx }}"
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="px-6 pb-6 text-sm text-[#B8C7C3] leading-relaxed border-t border-white/[0.06] pt-4">
                    {{ $faq['a'] }}
                </div>
            </div>
        @endforeach

        <div data-reveal="fade-up" class="pt-10 text-center">
            <p class="text-sm text-[#9CB4AE] mb-4">Still have a specific question?</p>
            <a href="{{ route('website.contact') }}" class="menu-magnetic inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#C9A050] text-[#051411] text-xs font-extrabold uppercase tracking-wider">
                <span>Ask Our Concierge →</span>
            </a>
        </div>
    </section>
</div>
@endsection
