@extends('layouts.website')

@section('title', 'Privacy Policy — MENU (Secret Menu Private Limited)')
@section('meta_description', 'Official Privacy Policy for MENU mobile application, website, and counter dining services — compliant with Sri Lanka PDPA, Google Play, and Apple App Store standards.')

@section('content')
<div class="pb-24">

    <!-- Editorial Header -->
    <section class="pt-12 sm:pt-16 pb-10 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-mono text-[#9CB4AE] mb-4">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-950/80 border border-emerald-500/30 text-emerald-300">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <span>Sri Lanka PDPA &amp; App Store Data Compliance</span>
            </span>
            <span class="px-3 py-1 rounded-full bg-white/[0.04] border border-white/10">Effective: {{ date('F Y') }}</span>
        </div>

        <h1 data-reveal="split-mask" class="font-display text-3xl sm:text-5xl font-bold text-[#F5F2EA] leading-tight">
            Privacy <span class="text-gold-gradient">Policy</span>
        </h1>
        <p data-reveal="fade-up" data-delay="90" class="text-sm sm:text-base text-[#B8C7C3] mt-4 max-w-3xl leading-relaxed">
            <strong class="text-[#F5F2EA]">Secret Menu Private Limited</strong> ("MENU", "we", "us") respects your privacy and is committed to protecting your personal data in accordance with the <strong class="text-[#F5F2EA]">Personal Data Protection Act, No. 9 of 2022 (Sri Lanka)</strong> as well as Google Play and Apple App Store privacy standards.
        </p>
        <div data-reveal="line-wipe" class="h-px w-full bg-gradient-to-r from-[#C9A050]/50 via-white/15 to-transparent mt-8"></div>
    </section>

    <!-- Policy Grid -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
        <!-- Sticky Index -->
        <aside class="lg:col-span-4">
            <div class="lg:sticky lg:top-28 menu-glass rounded-3xl p-6 space-y-4">
                <span class="text-[10px] font-mono uppercase tracking-ultra text-[#C9A050]">POLICY SECTIONS</span>
                <nav class="flex flex-col space-y-2 text-xs font-mono text-[#B8C7C3]">
                    <a href="#priv-1" class="py-1.5 hover:text-[#C9A050] transition-colors">01 · Information We Collect</a>
                    <a href="#priv-2" class="py-1.5 hover:text-[#C9A050] transition-colors">02 · How We Use Your Data</a>
                    <a href="#priv-3" class="py-1.5 hover:text-[#C9A050] transition-colors">03 · Payments &amp; Security</a>
                    <a href="#priv-4" class="py-1.5 hover:text-[#C9A050] transition-colors">04 · Data Sharing &amp; Fleet</a>
                    <a href="#priv-5" class="py-1.5 hover:text-[#C9A050] transition-colors">05 · Retention &amp; Deletion Rights</a>
                    <a href="#priv-6" class="py-1.5 hover:text-[#C9A050] transition-colors">06 · Contact Data Protection</a>
                </nav>
                <div class="pt-4 border-t border-white/10 text-[11px] text-[#8BA39E]">
                    Also see: <a href="{{ route('terms') }}" class="text-[#C9A050] hover:underline font-semibold">Terms &amp; Conditions →</a>
                </div>
            </div>
        </aside>

        <!-- Content -->
        <div class="lg:col-span-8 space-y-6">
            <article id="priv-1" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">01</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">INFORMATION WE COLLECT</h2>
                </div>
                <ul class="space-y-3 text-sm text-[#C4D3CF] leading-relaxed">
                    <li class="flex items-start gap-3"><span class="text-[#C9A050] mt-1">✦</span><div><strong class="text-[#F5F2EA]">Account &amp; Contact Information:</strong> Your full name, phone number, email address, and company/workplace details provided during mobile app registration or website inquiries.</div></li>
                    <li class="flex items-start gap-3"><span class="text-[#C9A050] mt-1">✦</span><div><strong class="text-[#F5F2EA]">Delivery &amp; Location Details:</strong> Workplace and dinner delivery addresses, drop-off instructions, and GPS coordinates strictly required to route our delivery fleet accurately.</div></li>
                    <li class="flex items-start gap-3"><span class="text-[#C9A050] mt-1">✦</span><div><strong class="text-[#F5F2EA]">Order &amp; Subscription Records:</strong> Selected meal plans, dish swaps, hold dates, dietary preferences, counter receipts, and uploaded bank transfer deposit slips for payment verification.</div></li>
                </ul>
            </article>

            <article id="priv-2" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">02</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">HOW WE USE YOUR INFORMATION</h2>
                </div>
                <ul class="space-y-3 text-sm text-[#C4D3CF] leading-relaxed">
                    <li class="flex items-start gap-3"><span class="text-[#C9A050] mt-1">✦</span><div>Preparing, customizing, and dispatching your daily scheduled meals and catering orders accurately.</div></li>
                    <li class="flex items-start gap-3"><span class="text-[#C9A050] mt-1">✦</span><div>Sending essential operational alerts including delivery notifications, order receipts, and the mandatory 3-day subscription renewal countdown.</div></li>
                    <li class="flex items-start gap-3"><span class="text-[#C9A050] mt-1">✦</span><div>Verifying payment settlements, issuing tax/counter receipts, and resolving customer support requests.</div></li>
                    <li class="flex items-start gap-3"><span class="text-[#C9A050] mt-1">✦</span><div>We <strong class="text-[#F5F2EA]">never sell, rent, or trade</strong> your personal contact information to third-party advertisers.</div></li>
                </ul>
            </article>

            <article id="priv-3" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">03</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">PAYMENT SECURITY &amp; TECHNICAL SAFEGUARDS</h2>
                </div>
                <p class="text-sm text-[#C4D3CF] leading-relaxed">
                    All traffic between your device, the MENU mobile app, and our servers is encrypted via HTTPS/TLS. Passwords are stored using modern one-way cryptographic hashing, and administrative access to customer data is strictly role-gated and audit-logged.
                </p>
            </article>

            <article id="priv-4" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">04</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">DATA SHARING &amp; COOKIES</h2>
                </div>
                <p class="text-sm text-[#C4D3CF] leading-relaxed">
                    Customer delivery addresses and contact numbers are shared exclusively with assigned MENU delivery personnel to complete drop-offs, and with secure infrastructure/payment providers under strict confidentiality obligations. Essential session cookies are used strictly for site security (CSRF protection) and smooth UI session preferences.
                </p>
            </article>

            <article id="priv-5" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">05</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">YOUR RIGHTS &amp; ACCOUNT DELETION</h2>
                </div>
                <p class="text-sm text-[#C4D3CF] leading-relaxed">
                    You have the right to request access to, correction of, or permanent deletion of your MENU account and personal data at any time. Financial transaction invoices may be retained strictly where required by Sri Lankan tax and accounting regulations. To submit a data or account deletion request, contact <a href="mailto:hello@menusrilanka.com" class="text-[#C9A050] hover:underline font-semibold">hello@menusrilanka.com</a>.
                </p>
            </article>

            <article id="priv-6" data-reveal="fade-up" class="menu-glass rounded-3xl p-6 sm:p-8 space-y-3">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/40 text-[#C9A050] font-mono font-bold text-xs flex items-center justify-center shrink-0">06</span>
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#F5F2EA]">DATA PROTECTION CONTACT</h2>
                </div>
                <p class="text-sm text-[#C4D3CF] leading-relaxed">
                    <strong class="text-[#F5F2EA]">Secret Menu Private Limited (MENU)</strong><br>
                    Colombo, Sri Lanka<br>
                    Email: <a href="mailto:hello@menusrilanka.com" class="text-[#C9A050] hover:underline">hello@menusrilanka.com</a> · Web: menusrilanka.com
                </p>
            </article>
        </div>
    </section>
</div>
@endsection
