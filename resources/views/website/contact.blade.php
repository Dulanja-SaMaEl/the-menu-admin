@extends('layouts.website')

@section('title', 'Contact Us — MENU Concierge Sri Lanka')
@section('meta_description', 'Get in touch with MENU for daily buffet inquiries, 20-day workplace meal subscriptions, corporate office accounts, or bespoke luxury event catering.')

@section('content')
<div class="pb-24" x-data="{ topic: '{{ old('topic', $defaultTopic ?? 'general') }}' }">

    <!-- Header -->
    <section class="pt-12 sm:pt-16 pb-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="max-w-2xl space-y-4">
            <span data-reveal="fade-up" class="text-[11px] font-mono uppercase tracking-ultra text-[#C9A050] block">HOSPITALITY CONCIERGE</span>
            <h1 data-reveal="split-mask" data-delay="70" class="font-display text-4xl sm:text-6xl font-bold text-[#F5F2EA] leading-[1.04]">
                Let’s Craft Your <span class="text-gold-gradient">Experience.</span>
            </h1>
            <p data-reveal="fade-up" data-delay="130" class="text-sm sm:text-base text-[#9CB4AE] leading-relaxed">
                Reach our team for workplace meal plan onboarding, custom event catering proposals, counter dining questions, or partnership inquiries.
            </p>
        </div>
        <div data-reveal="line-wipe" class="h-px w-full bg-gradient-to-r from-[#C9A050]/50 via-white/15 to-transparent mt-10"></div>
    </section>

    <!-- Main Split Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">

        <!-- Left Direct Channels -->
        <div class="lg:col-span-5 space-y-5" data-reveal="fade-right">
            <div class="menu-glass rounded-3xl p-7 space-y-6">
                <div>
                    <span class="text-[10px] font-mono uppercase tracking-ultra text-[#C9A050]">DIRECT CHANNELS</span>
                    <h2 class="font-display text-2xl font-bold text-[#F5F2EA] mt-1">MENU Colombo</h2>
                </div>

                <div class="space-y-4 text-sm">
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.07]">
                        <span class="w-9 h-9 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/30 text-[#C9A050] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <div>
                            <span class="text-[10px] font-mono uppercase tracking-wider text-[#8BA39E] block">Concierge Email</span>
                            <a href="mailto:hello@menusrilanka.com" class="text-[#F5F2EA] font-semibold hover:text-[#C9A050] transition-colors">hello@menusrilanka.com</a>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.07]">
                        <span class="w-9 h-9 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/30 text-[#C9A050] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <span class="text-[10px] font-mono uppercase tracking-wider text-[#8BA39E] block">Operating Hours</span>
                            <span class="text-[#F5F2EA] font-semibold block">Daily · 07:00 AM – 09:30 PM</span>
                            <span class="text-xs text-[#9CB4AE]">Breakfast, Lunch &amp; Dinner Services</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/[0.03] border border-white/[0.07]">
                        <span class="w-9 h-9 rounded-xl bg-[#C9A050]/15 border border-[#C9A050]/30 text-[#C9A050] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div>
                            <span class="text-[10px] font-mono uppercase tracking-wider text-[#8BA39E] block">Central Kitchen &amp; Counter</span>
                            <span class="text-[#F5F2EA] font-semibold block">Colombo, Western Province</span>
                            <span class="text-xs text-[#9CB4AE]">Secret Menu Private Limited · Sri Lanka</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="menu-glass-subtle rounded-3xl p-6 space-y-2">
                <span class="text-[10px] font-mono uppercase tracking-ultra text-[#C9A050]">RESPONSE GUARANTEE</span>
                <p class="text-xs sm:text-sm text-[#B8C7C3] leading-relaxed">
                    All subscription onboarding requests and event catering proposals receive a personal concierge callback within <strong class="text-[#F5F2EA]">2 business hours</strong>.
                </p>
            </div>
        </div>

        <!-- Right Interactive Concierge Form -->
        <div class="lg:col-span-7" data-reveal="fade-left" data-delay="100">
            <form method="POST" action="{{ route('website.contact.submit') }}" class="menu-glass rounded-3xl p-6 sm:p-10 space-y-6">
                @csrf
                <input type="hidden" name="topic" :value="topic">

                <!-- Topic Selector Tabs -->
                <div>
                    <label class="text-[11px] font-mono uppercase tracking-ultra text-[#C9A050] block mb-3">Select Inquiry Type</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <button type="button" @click="topic = 'general'"
                                :class="topic === 'general' ? 'bg-[#C9A050] text-[#051411] border-[#C9A050] font-extrabold' : 'bg-white/[0.04] text-[#C4D3CF] border-white/10 hover:border-[#C9A050]/45 font-semibold'"
                                class="py-3 px-4 rounded-2xl border text-xs uppercase tracking-wider transition-all cursor-pointer">
                            General Inquiry
                        </button>
                        <button type="button" @click="topic = 'subscriptions'"
                                :class="topic === 'subscriptions' ? 'bg-[#C9A050] text-[#051411] border-[#C9A050] font-extrabold' : 'bg-white/[0.04] text-[#C4D3CF] border-white/10 hover:border-[#C9A050]/45 font-semibold'"
                                class="py-3 px-4 rounded-2xl border text-xs uppercase tracking-wider transition-all cursor-pointer">
                            Meal Subscriptions
                        </button>
                        <button type="button" @click="topic = 'catering'"
                                :class="topic === 'catering' ? 'bg-[#C9A050] text-[#051411] border-[#C9A050] font-extrabold' : 'bg-white/[0.04] text-[#C4D3CF] border-white/10 hover:border-[#C9A050]/45 font-semibold'"
                                class="py-3 px-4 rounded-2xl border text-xs uppercase tracking-wider transition-all cursor-pointer">
                            Events &amp; Catering
                        </button>
                    </div>
                </div>

                @if($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-950/60 border border-rose-500/40 text-xs text-rose-200 space-y-1">
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="contact_name" class="block text-xs font-mono uppercase tracking-wider text-[#B8C7C3] mb-2">Full Name *</label>
                        <input id="contact_name" name="name" type="text" required value="{{ old('name') }}" placeholder="Your full name"
                               class="w-full px-4 py-3 rounded-2xl bg-black/35 border border-white/15 focus:border-[#C9A050] text-sm text-[#F5F2EA] placeholder-[#6B8680] focus:outline-none transition-colors">
                    </div>
                    <div>
                        <label for="contact_phone" class="block text-xs font-mono uppercase tracking-wider text-[#B8C7C3] mb-2">Phone / WhatsApp *</label>
                        <input id="contact_phone" name="phone" type="text" required value="{{ old('phone') }}" placeholder="+94 7X XXX XXXX"
                               class="w-full px-4 py-3 rounded-2xl bg-black/35 border border-white/15 focus:border-[#C9A050] text-sm text-[#F5F2EA] placeholder-[#6B8680] focus:outline-none transition-colors">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="contact_email" class="block text-xs font-mono uppercase tracking-wider text-[#B8C7C3] mb-2">Email Address *</label>
                        <input id="contact_email" name="email" type="email" required value="{{ old('email') }}" placeholder="you@company.com"
                               class="w-full px-4 py-3 rounded-2xl bg-black/35 border border-white/15 focus:border-[#C9A050] text-sm text-[#F5F2EA] placeholder-[#6B8680] focus:outline-none transition-colors">
                    </div>
                    <div x-show="topic !== 'general'" x-cloak>
                        <label for="contact_company" class="block text-xs font-mono uppercase tracking-wider text-[#B8C7C3] mb-2"
                               x-text="topic === 'catering' ? 'Event Venue / Organization' : 'Company / Workplace'"></label>
                        <input id="contact_company" name="company" type="text" value="{{ old('company') }}" placeholder="Optional"
                               class="w-full px-4 py-3 rounded-2xl bg-black/35 border border-white/15 focus:border-[#C9A050] text-sm text-[#F5F2EA] placeholder-[#6B8680] focus:outline-none transition-colors">
                    </div>
                    <div x-show="topic === 'general'">
                        <label for="contact_company_alt" class="block text-xs font-mono uppercase tracking-wider text-[#B8C7C3] mb-2">Organization (Optional)</label>
                        <input id="contact_company_alt" name="company" type="text" value="{{ old('company') }}" placeholder="Optional"
                               class="w-full px-4 py-3 rounded-2xl bg-black/35 border border-white/15 focus:border-[#C9A050] text-sm text-[#F5F2EA] placeholder-[#6B8680] focus:outline-none transition-colors">
                    </div>
                </div>

                <div x-show="topic === 'catering' || topic === 'subscriptions'" x-cloak>
                    <label for="contact_guests" class="block text-xs font-mono uppercase tracking-wider text-[#B8C7C3] mb-2"
                           x-text="topic === 'catering' ? 'Estimated Guest Count & Date' : 'Team Size / Number of Daily Meals'"></label>
                    <input id="contact_guests" name="guest_count" type="text" value="{{ old('guest_count') }}" placeholder="e.g. 50 guests on Dec 20 / 15 workplace meals"
                           class="w-full px-4 py-3 rounded-2xl bg-black/35 border border-white/15 focus:border-[#C9A050] text-sm text-[#F5F2EA] placeholder-[#6B8680] focus:outline-none transition-colors">
                </div>

                <div>
                    <label for="contact_message" class="block text-xs font-mono uppercase tracking-wider text-[#B8C7C3] mb-2">Your Message *</label>
                    <textarea id="contact_message" name="message" rows="5" required placeholder="Tell us about your preferred dishes, delivery location, or event vision..."
                              class="w-full px-4 py-3 rounded-2xl bg-black/35 border border-white/15 focus:border-[#C9A050] text-sm text-[#F5F2EA] placeholder-[#6B8680] focus:outline-none transition-colors resize-none">{{ old('message') }}</textarea>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                    <p class="text-[11px] text-[#8BA39E]">
                        By submitting, you agree to our <a href="{{ route('privacy') }}" class="text-[#C9A050] hover:underline">Privacy Policy</a>.
                    </p>
                    <button type="submit"
                            class="menu-magnetic inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] hover:brightness-110 text-[#051411] font-extrabold text-xs uppercase tracking-[0.14em] shadow-[0_12px_32px_rgba(201,160,80,0.35)] cursor-pointer transition-all">
                        <span>Send to Concierge</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
