<footer class="relative bg-[#030D0B] border-t border-[#C9A050]/15 overflow-hidden">
    <!-- Subtle Ambient Gold Hairline Glow -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-2/3 h-px bg-gradient-to-r from-transparent via-[#C9A050]/60 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20 pb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-12 pb-14 border-b border-white/10">

            <!-- Brand Identity -->
            <div class="lg:col-span-4 space-y-5" data-reveal="fade-up">
                <a href="{{ route('website.home') }}" class="inline-flex items-center gap-3">
                    <img src="{{ asset('images/logo-clean.svg') }}" alt="MENU" class="h-10 w-auto" onerror="this.style.display='none'">
                    <div>
                        <span class="font-display text-2xl font-bold tracking-[0.22em] text-[#F5F2EA] block leading-none">MENU</span>
                        <span class="text-[10px] font-mono uppercase tracking-[0.24em] text-[#C9A050]">Crafted Flavours</span>
                    </div>
                </a>
                <p class="text-sm text-[#9CB4AE] leading-relaxed max-w-sm">
                    Elevated Sri Lankan gastronomy — uniting our daily gourmet buffet counter, scheduled 20-day workplace meal subscriptions, and bespoke luxury catering under one unmistakable culinary standard.
                </p>
                <p class="text-xs uppercase tracking-[0.2em] text-[#C9A050] pt-1">
                    Open Daily · 07:00 – 21:30
                </p>
            </div>

            <!-- Explore -->
            <div class="lg:col-span-3 space-y-4" data-reveal="fade-up" data-delay="80">
                <h4 class="text-[11px] font-semibold uppercase tracking-[0.24em] text-[#C9A050]">Discover</h4>
                <ul class="space-y-2.5 text-sm text-[#B8C7C3]">
                    <li><a href="{{ route('website.home') }}" class="hover:text-[#C9A050] transition-colors">Home</a></li>
                    <li><a href="{{ route('website.menu') }}" class="hover:text-[#C9A050] transition-colors">Culinary Menu</a></li>
                    <li><a href="{{ route('website.meal-plans') }}" class="hover:text-[#C9A050] transition-colors">Workplace Meal Plans</a></li>
                    <li><a href="{{ route('website.catering') }}" class="hover:text-[#C9A050] transition-colors">Events &amp; Catering</a></li>
                    <li><a href="{{ route('website.about') }}" class="hover:text-[#C9A050] transition-colors">About Us</a></li>
                </ul>
            </div>

            <!-- Support & Legal -->
            <div class="lg:col-span-2 space-y-4" data-reveal="fade-up" data-delay="140">
                <h4 class="text-[11px] font-semibold uppercase tracking-[0.24em] text-[#C9A050]">Information</h4>
                <ul class="space-y-2.5 text-sm text-[#B8C7C3]">
                    <li><a href="{{ route('website.contact') }}" class="hover:text-[#C9A050] transition-colors">Contact Us</a></li>
                    <li><a href="{{ route('website.faq') }}" class="hover:text-[#C9A050] transition-colors">FAQ</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-[#C9A050] transition-colors">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-[#C9A050] transition-colors">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Concierge Contact -->
            <div class="lg:col-span-3 space-y-4" data-reveal="fade-up" data-delay="200">
                <h4 class="text-[11px] font-semibold uppercase tracking-[0.24em] text-[#C9A050]">Concierge</h4>
                <div class="space-y-2.5 text-sm text-[#B8C7C3]">
                    <p>Colombo, Western Province, Sri Lanka</p>
                    <p><a href="mailto:hello@menusrilanka.com" class="hover:text-[#C9A050] transition-colors">hello@menusrilanka.com</a></p>
                    <p>menusrilanka.com</p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('website.contact') }}"
                       class="menu-magnetic inline-flex items-center gap-2 px-5 py-2.5 rounded-full border border-[#C9A050]/45 text-[#E6C988] hover:bg-[#C9A050] hover:text-[#051411] text-xs font-bold uppercase tracking-wider transition-all">
                        <span>Speak With Concierge</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Bar + Discreet Staff Portal Access -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-[#7C9690]">
            <p>© {{ date('Y') }} MENU (Secret Menu Private Limited). All rights reserved.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('terms') }}" class="hover:text-[#C9A050] transition-colors">Terms</a>
                <span class="text-white/15">•</span>
                <a href="{{ route('privacy') }}" class="hover:text-[#C9A050] transition-colors">Privacy</a>
                <span class="text-white/15">•</span>
                @auth
                    <a href="{{ auth()->user()->role === 'POS' ? route('pos.index') : route('dashboard') }}"
                       class="text-[#C9A050] hover:underline">
                        {{ auth()->user()->role === 'POS' ? 'Open POS Terminal →' : 'Open Admin Dashboard →' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-[#C9A050] transition-colors">
                        Staff Portal
                    </a>
                @endauth
            </div>
        </div>
    </div>
</footer>
