@extends('layouts.website')

@section('title', 'Terms and Conditions — MENU (Secret Menu Private Limited)')
@section('meta_description', 'Official Terms and Conditions for MENU subscription services, workplace delivery, cancellations, refunds, and allergen notice — Google Play & Apple App Store compliant.')

@section('content')
<div class="pb-24">

    <!-- Editorial Header -->
    <section class="pt-12 sm:pt-16 pb-10 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-mono text-[#9CB4AE] mb-4">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-950/80 border border-emerald-500/30 text-emerald-300">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>Google Play &amp; Apple App Store Compliance</span>
            </span>
            <span class="px-3 py-1 rounded-full bg-white/[0.04] border border-white/10">Last Updated: October 8, 2026</span>
        </div>

        <h1 data-reveal="split-mask" class="font-display text-3xl sm:text-5xl font-bold text-[#F5F2EA] leading-tight">
            Terms &amp; <span class="text-gold-gradient">Conditions</span>
        </h1>
        <p data-reveal="fade-up" data-delay="90" class="text-sm sm:text-base text-[#B8C7C3] mt-4 max-w-3xl leading-relaxed">
            Welcome to <strong class="text-[#F5F2EA]">Secret Menu Private Limited</strong> ("Company," "we," "us," or "our") operating <strong class="text-[#C9A050]">MENU</strong>, and the subscriber ("Customer," "you," or "your"). By subscribing to our services, downloading, or using our mobile application and website, you explicitly agree to comply with and be bound by the terms detailed below.
        </p>
        <div data-reveal="line-wipe" class="h-px w-full bg-gradient-to-r from-[#C9A050]/50 via-white/15 to-transparent mt-8"></div>
    </section>

    <!-- Main Legal Content with Sticky TOC -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

        <!-- Sticky Index -->
        <aside class="lg:col-span-4">
            <div class="lg:sticky lg:top-28 menu-glass rounded-3xl p-6 space-y-4">
                <span class="text-[10px] font-mono uppercase tracking-ultra text-[#C9A050]">CLAUSE DIRECTORY</span>
                <nav class="flex flex-col space-y-2 text-xs font-mono text-[#B8C7C3]">
                    <a href="#terms-1" class="py-1.5 hover:text-[#C9A050] transition-colors">01 · Core Subscription Model</a>
                    <a href="#terms-2" class="py-1.5 hover:text-[#C9A050] transition-colors">02 · Recurring Billing &amp; 3-Day Notice</a>
                    <a href="#terms-3" class="py-1.5 hover:text-[#C9A050] transition-colors">03 · Delivery &amp; Dynamic Logistics</a>
                    <a href="#terms-4" class="py-1.5 hover:text-[#C9A050] transition-colors">04 · Meal Swaps &amp; Account Holds</a>
                    <a href="#terms-5" class="py-1.5 hover:text-[#C9A050] transition-colors">05 · Cancellation &amp; Refund Policy</a>
                    <a href="#terms-6" class="py-1.5 text-rose-300 hover:text-rose-200 transition-colors">06 · Allergen Notice &amp; Waiver</a>
                </nav>
                <div class="pt-4 border-t border-white/10 text-[11px] text-[#8BA39E]">
                    Also see: <a href="{{ route('privacy') }}" class="text-[#C9A050] hover:underline font-semibold">Privacy Policy →</a>
                </div>
            </div>
        </aside>

        <!-- Clauses -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Section 1 -->
            <article id="terms-1" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">01</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">CORE SUBSCRIPTION MODEL &amp; MINIMUM COMMITMENT</h2>
                </div>
                <ul class="space-y-3 text-sm text-[#C4D3CF] leading-relaxed">
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Minimum Commitment:</strong> All subscriptions require a strict mandatory baseline commitment of a minimum of 20 meals over a 20-day period.</div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Workplace Delivery:</strong> Food is prepared in our centralized facility and delivered directly to the customer’s specified workplace address.</div>
                    </li>
                </ul>
            </article>

            <!-- Section 2 -->
            <article id="terms-2" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">02</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">RECURRING BILLING, AUTOMATIC ROLLOVER &amp; THE 3-DAY COUNTDOWN</h2>
                </div>
                <div class="p-4 rounded-2xl bg-[#C9A050]/10 border border-[#C9A050]/35 text-xs sm:text-sm text-[#F2DCAA]">
                    <strong>Automatic 3-Day Notice:</strong> You will receive a system alert and email 3 days before cycle renewal allowing you to modify your meal lineup or adjust preferences.
                </div>
                <ul class="space-y-3 text-sm text-[#C4D3CF] leading-relaxed">
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Recurring Structure:</strong> The subscription model operates on an automatically recurring cycle based on your start dates.</div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">The 3-Day Countdown:</strong> Before your active subscription cycle ends, the Company will issue a three (3) day countdown notification via email or system alert. This window allows you to modify or change your meal selections and review updated subscription fees for the upcoming month.</div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Automatic Default Continuation:</strong> If you choose to ignore or do not make modifications before the 3-day countdown closes, the default menu choices selected during your current active month will automatically roll over to the next subscription cycle. You will be automatically billed for the new cycle using your payment method on file.</div>
                    </li>
                </ul>
            </article>

            <!-- Section 3 -->
            <article id="terms-3" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">03</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">DELIVERY PROTOCOLS, LOGISTICS &amp; DYNAMIC TRANSPORTATION CHARGES</h2>
                </div>
                <ul class="space-y-3 text-sm text-[#C4D3CF] leading-relaxed">
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Initial Pricing:</strong> Transportation and logistics costs are calculated dynamically based on the exact delivery location provided at checkout.</div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div>
                            <strong class="text-[#F5F2EA]">Mid-Cycle Address Changes:</strong> If you change your delivery location in the middle of an active subscription cycle, the following rules apply:
                            <ul class="mt-2 space-y-1.5 pl-4 border-l border-[#C9A050]/35 text-xs sm:text-sm text-[#9CB4AE]">
                                <li>• If the new location falls within the same pricing tier/range as your previous location, no extra fees will apply.</li>
                                <li>• If the new location incurs higher transit costs, the Company reserves the absolute right to measure the financial difference and bill you for the logistics gap via a separate, independent invoice.</li>
                            </ul>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Drop-Off Liability Transfer:</strong> Deliveries are made to workplace thresholds, receptions, or security desks. The risk of loss, theft, and food spoilage passes entirely to the Customer immediately upon drop-off. The Company is not responsible for meals left unrefrigerated or delayed by building security protocols.</div>
                    </li>
                </ul>
            </article>

            <!-- Section 4 -->
            <article id="terms-4" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">04</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">CUSTOMER FLEXIBILITY: MEAL SWAPS &amp; ACCOUNT HOLDS</h2>
                </div>
                <div class="p-4 rounded-2xl bg-emerald-950/60 border border-emerald-500/35 text-xs sm:text-sm text-emerald-200">
                    <strong>24h Swaps &amp; 48h Holds (3-Day Cap):</strong> Switch meals up to 24h prior within the same price tier. Pause up to 3 days with 48h advance notice. The held value is automatically deducted from your next cycle invoice.
                </div>
                <ul class="space-y-3 text-sm text-[#C4D3CF] leading-relaxed">
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Meal Swaps (24-Hour Rule):</strong> If you wish to switch or swap an upcoming meal within your active plan, you must submit the change at least 24 hours in advance. Swaps are permitted only for meals within the equivalent price tier of your current plan.</div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div>
                            <strong class="text-[#F5F2EA]">Account Holds/Pauses (48-Hour Rule &amp; 3-Day Cap):</strong> If you are out of the office, traveling, or unavailable for specific days, you may pause your deliveries subject to the following structural limits:
                            <ul class="mt-2 space-y-2 pl-4 border-l border-emerald-500/35 text-xs sm:text-sm text-[#9CB4AE]">
                                <li>• <strong class="text-[#F5F2EA]">Advanced Notice:</strong> Any subscription hold or pause request must be submitted at least 48 hours prior to the affected delivery day. Same-day or late requests will not be processed, and the meal will count toward your total.</li>
                                <li>• <strong class="text-[#F5F2EA]">Maximum Hold Duration:</strong> You can place your subscription on hold for a strict maximum of three (3) days per subscription cycle.</li>
                                <li>• <strong class="text-[#F5F2EA]">Financial Credits (No Cash Refunds):</strong> The monetary value of the held days (up to 3 days maximum) will not be refunded in cash. Instead, the verified hold value will be automatically applied as a deduction/credit reduced from your next subscription renewal invoice.</li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </article>

            <!-- Section 5 -->
            <article id="terms-5" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">05</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">CANCELLATION AND REFUND POLICY</h2>
                </div>
                <ul class="space-y-3 text-sm text-[#C4D3CF] leading-relaxed">
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Bulk Inventory Protections:</strong> Because raw ingredients are sourced, scheduled, and prepared in bulk based on forecast subscription numbers, pro-rated refunds for mid-cycle cancellations are strictly prohibited.</div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Proper Cancellation:</strong> To cancel your subscription without being billed for the next cycle, you must officially submit your cancellation request before the 3-day renewal countdown window closes.</div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-[#C9A050] mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Company Termination Rights:</strong> The Company reserves the right to terminate service immediately if a delivery zone becomes unsafe, payment structures fail, or in cases of customer hostility.</div>
                    </li>
                </ul>
            </article>

            <!-- Section 6 -->
            <article id="terms-6" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4 border border-rose-500/40">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-rose-500/20 border border-rose-400/40 text-rose-300 font-mono font-bold text-xs flex items-center justify-center shrink-0">06</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-rose-200">ALLERGEN NOTICE &amp; ALLERGY LIABILITY WAIVER</h2>
                </div>
                <div class="p-4 rounded-2xl bg-rose-950/55 border border-rose-500/35 text-xs sm:text-sm text-rose-200">
                    <strong>Common Food Allergens Present:</strong> Nuts, Dairy, Soy, Wheat, Gluten, Eggs, Shellfish. Cross-contamination cannot be 100% ruled out.
                </div>
                <ul class="space-y-3 text-sm text-[#C4D3CF] leading-relaxed">
                    <li class="flex items-start gap-3">
                        <span class="text-rose-400 mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Allergy Disclaimer:</strong> The Company prepares meals in a commercial kitchen facility that handles common food allergens (including but not limited to nuts, dairy, soy, wheat, gluten, eggs, and shellfish).</div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-rose-400 mt-1">✦</span>
                        <div><strong class="text-[#F5F2EA]">Customer Responsibility:</strong> While we maintain high sanitation standards, we cannot guarantee completely allergen-free prep. Customers with severe food allergies must review ingredients carefully before subscribing. By ordering, you acknowledge this risk and release Secret Menu Private Limited from any legal liability regarding accidental cross-contamination or allergic reactions.</div>
                    </li>
                </ul>
                <div class="pt-4 border-t border-white/10 text-xs font-mono text-[#8BA39E]">
                    Governed by the laws of the Democratic Socialist Republic of Sri Lanka · Secret Menu Private Limited.
                </div>
            </article>
        </div>
    </section>
</div>
@endsection
