@extends('layouts.website')

@section('title', 'Culinary Menu — MENU Sri Lanka')
@section('meta_description', 'Explore the live MENU culinary and beverage catalog: authentic Sri Lankan breakfast, lunch, dinner, curries, sambols, and chilled house drinks.')

@section('content')
<div x-data="{
        items: {{ Js::from($dishes) }},
        slots: {{ Js::from($slots) }},
        activeSlot: 'All',
        search: '',
        sortBy: 'featured',
        sortOpen: false,
        currentPage: 1,
        perPage: 12,
        selectedDish: null,
        fallbackImg: '{{ asset('website/frames/journey/frame_195.webp') }}',
        sortLabels: {
            featured: 'Top Rated',
            name: 'Name (A–Z)',
            price_asc: 'Price: Low to High',
            price_desc: 'Price: High to Low'
        },
        get filtered() {
            const q = this.search.trim().toLowerCase();
            let list = this.items.filter(item => {
                const matchSlot = this.activeSlot === 'All' || item.slot === this.activeSlot;
                const matchSearch = !q || item.name.toLowerCase().includes(q) || (item.description || '').toLowerCase().includes(q) || (item.slot || '').toLowerCase().includes(q);
                return matchSlot && matchSearch;
            });
            if (this.sortBy === 'price_asc') list = [...list].sort((a, b) => a.price - b.price);
            else if (this.sortBy === 'price_desc') list = [...list].sort((a, b) => b.price - a.price);
            else if (this.sortBy === 'name') list = [...list].sort((a, b) => a.name.localeCompare(b.name));
            return list;
        },
        get totalPages() {
            return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },
        get paginated() {
            const safePage = Math.min(this.currentPage, this.totalPages);
            const start = (safePage - 1) * this.perPage;
            return this.filtered.slice(start, start + this.perPage);
        },
        get pageRangeStart() {
            if (this.filtered.length === 0) return 0;
            return (Math.min(this.currentPage, this.totalPages) - 1) * this.perPage + 1;
        },
        get pageRangeEnd() {
            return Math.min(Math.min(this.currentPage, this.totalPages) * this.perPage, this.filtered.length);
        },
        get visiblePages() {
            const total = this.totalPages;
            const cur = Math.min(this.currentPage, total);
            if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
            const pages = [1];
            if (cur > 3) pages.push('...');
            const start = Math.max(2, cur - 1);
            const end = Math.min(total - 1, cur + 1);
            for (let i = start; i <= end; i++) pages.push(i);
            if (cur < total - 2) pages.push('...');
            pages.push(total);
            return pages;
        },
        slotCount(slot) {
            if (slot === 'All') return this.items.length;
            return this.items.filter(i => i.slot === slot).length;
        },
        selectSlot(slot) {
            this.activeSlot = slot;
            this.currentPage = 1;
        },
        setSort(val) {
            this.sortBy = val;
            this.sortOpen = false;
            this.currentPage = 1;
        },
        goToPage(p) {
            if (p === '...' || p < 1 || p > this.totalPages || p === this.currentPage) return;
            this.currentPage = p;
            const topEl = document.getElementById('menu-catalog-top');
            if (topEl) {
                if (window.__menuLenis) {
                    window.__menuLenis.scrollTo(topEl, { offset: -96, duration: 0.85 });
                } else {
                    const y = topEl.getBoundingClientRect().top + window.scrollY - 96;
                    window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
                }
            }
        },
        formatPrice(v) {
            return Number(v || 0).toLocaleString('en-LK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    }"
    @keydown.escape.window="selectedDish = null; sortOpen = false"
    class="pb-24">

    <!-- Editorial Header -->
    <section class="relative pt-10 sm:pt-14 pb-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="max-w-2xl">
                <span data-reveal="fade-up" class="text-[11px] uppercase tracking-[0.26em] text-[#C9A050] font-medium block mb-3">Culinary Collection</span>
                <h1 data-reveal="split-mask" data-delay="60" class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-[#F5F2EA] leading-[1.04]">
                    The <span class="text-gold-gradient">MENU</span> Catalog
                </h1>
                <p data-reveal="fade-up" data-delay="110" class="text-sm sm:text-base text-[#9CB4AE] mt-4 leading-relaxed">
                    Browse freshly prepared Sri Lankan meals, slow-cooked curries, vibrant sambols, and chilled house beverages available at our daily counter.
                </p>
            </div>
            <div data-reveal="fade-up" data-delay="150" class="text-xs text-[#B8C7C3] px-4 py-2.5 rounded-full menu-glass-subtle w-max">
                Showing <strong class="text-[#C9A050] font-semibold" x-text="pageRangeStart + '–' + pageRangeEnd"></strong> of <strong class="text-[#F5F2EA]" x-text="filtered.length"></strong> dishes
            </div>
        </div>
        <div data-reveal="line-wipe" class="h-px w-full bg-gradient-to-r from-[#C9A050]/45 via-white/10 to-transparent mt-8 sm:mt-10"></div>
    </section>

    <!-- Clean Architectural Filter, Search & Custom Sort Toolbar (Zero Sticky Gap) -->
    <section id="menu-catalog-top" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 sm:mb-10">
        <div class="menu-glass rounded-3xl p-4 sm:p-5 space-y-4">

            <!-- Top Row: Search + Custom Luxury Sort Dropdown -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-[#8BA39E] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text"
                           x-model="search"
                           @input="currentPage = 1"
                           placeholder="Search rice & curry, meats, sambols, or beverages..."
                           class="w-full pl-11 pr-10 py-3 rounded-2xl bg-[#051411]/80 border border-white/12 focus:border-[#C9A050] text-sm text-[#F5F2EA] placeholder-[#7C9690] focus:outline-none transition-colors min-h-[46px]">
                    <button type="button"
                            x-show="search.length > 0"
                            x-cloak
                            @click="search = ''; currentPage = 1"
                            aria-label="Clear search"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full hover:bg-white/10 text-[#9CB4AE] hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Custom Frosted Sort Dropdown (100% consistent on Windows/macOS/iOS/Android) -->
                <div class="relative sm:w-56 shrink-0" @click.outside="sortOpen = false">
                    <button type="button"
                            @click="sortOpen = !sortOpen"
                            :aria-expanded="sortOpen"
                            class="w-full px-4 py-3 rounded-2xl bg-[#051411]/80 border border-white/12 hover:border-[#C9A050]/50 text-xs sm:text-sm text-[#F5F2EA] flex items-center justify-between gap-2 transition-colors cursor-pointer min-h-[46px]">
                        <span class="truncate">
                            <span class="text-[#8BA39E] mr-1">Sort:</span>
                            <span class="font-semibold text-[#E6C988]" x-text="sortLabels[sortBy]"></span>
                        </span>
                        <svg class="w-4 h-4 text-[#C9A050] shrink-0 transition-transform duration-200" :class="sortOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="sortOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-full rounded-2xl bg-[#081F1A] border border-[#C9A050]/30 shadow-2xl py-1.5 z-40">
                        <template x-for="(label, key) in sortLabels" :key="key">
                            <button type="button"
                                    @click="setSort(key)"
                                    :class="sortBy === key ? 'bg-[#C9A050]/15 text-[#E6C988] font-semibold' : 'text-[#C4D3CF] hover:bg-white/[0.06] hover:text-white'"
                                    class="w-full px-4 py-2.5 text-left text-xs sm:text-sm flex items-center justify-between transition-colors cursor-pointer">
                                <span x-text="label"></span>
                                <svg x-show="sortBy === key" class="w-3.5 h-3.5 text-[#C9A050]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Category Pills Row (Swipeable on Mobile, Clean Wrap on Desktop) -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pt-1">
                <button type="button"
                        @click="selectSlot('All')"
                        :class="activeSlot === 'All' ? 'bg-[#C9A050] text-[#051411] border-[#C9A050] font-bold shadow-[0_6px_18px_rgba(201,160,80,0.28)]' : 'bg-white/[0.04] text-[#C4D3CF] border-white/10 hover:border-[#C9A050]/45 hover:text-white font-medium'"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs uppercase tracking-wider shrink-0 transition-all cursor-pointer min-h-[40px]">
                    <span>All</span>
                    <span class="text-[10px] opacity-75" x-text="slotCount('All')"></span>
                </button>
                <template x-for="slot in slots" :key="slot">
                    <button type="button"
                            @click="selectSlot(slot)"
                            :class="activeSlot === slot ? 'bg-[#C9A050] text-[#051411] border-[#C9A050] font-bold shadow-[0_6px_18px_rgba(201,160,80,0.28)]' : 'bg-white/[0.04] text-[#C4D3CF] border-white/10 hover:border-[#C9A050]/45 hover:text-white font-medium'"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs uppercase tracking-wider shrink-0 transition-all cursor-pointer min-h-[40px]">
                        <span x-text="slot"></span>
                        <span class="text-[10px] opacity-75" x-text="slotCount(slot)"></span>
                    </button>
                </template>
            </div>
        </div>
    </section>

    <!-- Paginated Dish Grid (12 Crisp Cards per Page) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div x-show="paginated.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
            <template x-for="dish in paginated" :key="dish.id">
                <article @click="selectedDish = dish"
                         class="menu-shimmer-card menu-glass rounded-3xl overflow-hidden flex flex-col group hover:border-[#C9A050]/50 hover:-translate-y-1 transition-all duration-300 cursor-pointer">
                    <div class="relative aspect-[16/10] overflow-hidden bg-[#051411]">
                        <div class="w-full h-full menu-dish-mask">
                            <img :src="dish.image_url"
                                 :alt="dish.name"
                                 loading="lazy"
                                 x-on:error="$event.target.src = fallbackImg"
                                 class="w-full h-full object-cover scale-[1.08] group-hover:scale-[1.15] transition-transform duration-700">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#051411] via-transparent to-transparent pointer-events-none"></div>
                        <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-[#051411]/85 backdrop-blur-md border border-[#C9A050]/30 text-[10px] font-semibold uppercase tracking-wider text-[#E6C988]" x-text="dish.slot"></span>
                        <span class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-[#051411]/85 backdrop-blur-md border border-white/15 text-[11px] font-semibold text-[#F5F2EA]" x-text="'★ ' + Number(dish.rating).toFixed(1)"></span>
                    </div>

                    <div class="p-5 sm:p-6 flex flex-col flex-1 justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] text-[#8BA39E] mb-1.5">
                                <span x-text="dish.portion_size"></span>
                                <template x-if="dish.brand">
                                    <span>· <span x-text="dish.brand" class="text-[#C9A050]"></span></span>
                                </template>
                                <template x-if="dish.calories">
                                    <span>· <span x-text="dish.calories + ' kcal'"></span></span>
                                </template>
                            </div>
                            <h3 class="font-display text-lg font-bold text-[#F5F2EA] group-hover:text-[#C9A050] transition-colors leading-snug line-clamp-2" x-text="dish.name"></h3>
                            <p class="text-xs text-[#9CB4AE] mt-2 leading-relaxed line-clamp-2" x-text="dish.description"></p>
                        </div>

                        <div class="pt-4 mt-5 border-t border-white/10 flex items-center justify-between gap-3">
                            <span class="text-base sm:text-lg font-bold text-[#C9A050]" x-text="'Rs. ' + formatPrice(dish.price)"></span>
                            <span class="text-[11px] text-[#B8C7C3] group-hover:text-[#E6C988] transition-colors inline-flex items-center gap-1">
                                <span>Details</span>
                                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        <!-- Luxury Responsive Pagination Bar -->
        <nav x-show="totalPages > 1"
             x-cloak
             aria-label="Menu pagination"
             class="mt-12 flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-white/10">
            <p class="text-xs text-[#9CB4AE]">
                Page <strong class="text-[#F5F2EA]" x-text="Math.min(currentPage, totalPages)"></strong> of <strong class="text-[#F5F2EA]" x-text="totalPages"></strong>
                <span class="mx-2 text-white/20">·</span>
                Showing <span x-text="pageRangeStart + '–' + pageRangeEnd"></span> of <span x-text="filtered.length"></span> dishes
            </p>

            <div class="flex items-center flex-wrap justify-center gap-1.5 sm:gap-2">
                <!-- Previous -->
                <button type="button"
                        @click="goToPage(currentPage - 1)"
                        :disabled="currentPage <= 1"
                        class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-full border border-white/15 bg-white/[0.04] hover:border-[#C9A050]/55 hover:text-[#E6C988] text-xs font-semibold text-[#D6E2DF] disabled:opacity-35 disabled:cursor-not-allowed transition-all cursor-pointer min-h-[42px]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Prev</span>
                </button>

                <!-- Page Number Pills -->
                <template x-for="(p, idx) in visiblePages" :key="idx">
                    <button type="button"
                            @click="goToPage(p)"
                            :disabled="p === '...'"
                            :class="p === currentPage
                                ? 'bg-[#C9A050] text-[#051411] border-[#C9A050] font-bold shadow-[0_6px_18px_rgba(201,160,80,0.3)]'
                                : (p === '...' ? 'border-transparent bg-transparent text-[#7C9690] cursor-default' : 'bg-white/[0.04] text-[#D6E2DF] border-white/12 hover:border-[#C9A050]/55 hover:text-white cursor-pointer')"
                            class="min-w-[42px] min-h-[42px] px-3 rounded-full border text-xs transition-all flex items-center justify-center"
                            x-text="p"></button>
                </template>

                <!-- Next -->
                <button type="button"
                        @click="goToPage(currentPage + 1)"
                        :disabled="currentPage >= totalPages"
                        class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-full border border-white/15 bg-white/[0.04] hover:border-[#C9A050]/55 hover:text-[#E6C988] text-xs font-semibold text-[#D6E2DF] disabled:opacity-35 disabled:cursor-not-allowed transition-all cursor-pointer min-h-[42px]">
                    <span>Next</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </nav>

        <!-- Empty Search State -->
        <div x-show="filtered.length === 0" x-cloak class="text-center py-16 sm:py-20 menu-glass rounded-3xl p-8">
            <p class="font-display text-2xl text-[#F5F2EA]">No matching dishes found</p>
            <p class="text-sm text-[#9CB4AE] mt-2">Try clearing your search or selecting another culinary category.</p>
            <button type="button" @click="activeSlot = 'All'; search = ''; currentPage = 1" class="mt-5 px-6 py-3 rounded-full bg-[#C9A050] text-[#051411] text-xs font-bold uppercase tracking-wider cursor-pointer min-h-[44px]">
                Reset Filters
            </button>
        </div>
    </section>

    <!-- Dish Quick-View Modal -->
    <div x-show="selectedDish !== null"
         x-cloak
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-180"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="selectedDish = null"
         class="fixed inset-0 z-[80] bg-black/80 backdrop-blur-md flex items-center justify-center p-4 sm:p-6">
        <div x-show="selectedDish !== null"
             x-transition:enter="transition ease-out duration-250"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="relative w-full max-w-xl menu-glass rounded-3xl overflow-hidden border border-[#C9A050]/35 shadow-2xl">
            <button type="button"
                    @click="selectedDish = null"
                    aria-label="Close dish details"
                    class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-[#051411]/85 border border-white/15 text-white hover:border-[#C9A050] hover:text-[#C9A050] flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <template x-if="selectedDish">
                <div>
                    <div class="relative aspect-[16/9] bg-[#051411] overflow-hidden">
                        <div class="w-full h-full menu-dish-mask">
                            <img :src="selectedDish.image_url" :alt="selectedDish.name" x-on:error="$event.target.src = fallbackImg" class="w-full h-full object-cover scale-[1.06]">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#051411] via-transparent to-transparent pointer-events-none"></div>
                        <span class="absolute bottom-4 left-6 px-3 py-1 rounded-full bg-[#051411]/85 border border-[#C9A050]/35 text-[10px] uppercase tracking-wider font-semibold text-[#E6C988]" x-text="selectedDish.slot"></span>
                    </div>
                    <div class="p-6 sm:p-8 space-y-4">
                        <div>
                            <h3 class="font-display text-2xl sm:text-3xl font-bold text-[#F5F2EA]" x-text="selectedDish.name"></h3>
                            <p class="text-sm text-[#B8C7C3] mt-2 leading-relaxed" x-text="selectedDish.description"></p>
                        </div>
                        <div class="grid grid-cols-3 gap-3 py-4 border-y border-white/10 text-xs">
                            <div>
                                <span class="text-[#8BA39E] block text-[10px] uppercase tracking-wider">Portion</span>
                                <span class="text-[#F5F2EA] font-semibold mt-0.5 block" x-text="selectedDish.portion_size"></span>
                            </div>
                            <div>
                                <span class="text-[#8BA39E] block text-[10px] uppercase tracking-wider">Preparation</span>
                                <span class="text-[#F5F2EA] font-semibold mt-0.5 block" x-text="selectedDish.prep_time"></span>
                            </div>
                            <div>
                                <span class="text-[#8BA39E] block text-[10px] uppercase tracking-wider">Rating</span>
                                <span class="text-[#C9A050] font-semibold mt-0.5 block" x-text="'★ ' + Number(selectedDish.rating).toFixed(1)"></span>
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider text-[#8BA39E] block">Counter Price</span>
                                <span class="text-2xl font-bold text-[#C9A050]" x-text="'Rs. ' + formatPrice(selectedDish.price)"></span>
                            </div>
                            <a href="{{ route('website.contact', ['topic' => 'catering']) }}"
                               class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-[#C9A050] to-[#B08434] text-[#051411] text-xs font-bold uppercase tracking-wider min-h-[44px]">
                                <span>Inquire For Group / Event →</span>
                            </a>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Packaging Transparency Note -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14">
        <div data-reveal="fade-up" class="menu-glass-subtle rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 border border-[#C9A050]/20">
            <div>
                <span class="text-[11px] uppercase tracking-[0.22em] text-[#C9A050] font-medium">Counter Policy</span>
                <h3 class="font-display text-xl text-[#F5F2EA] mt-1">Takeaway Packaging &amp; Allergen Care</h3>
                <p class="text-xs sm:text-sm text-[#9CB4AE] mt-1.5 max-w-2xl leading-relaxed">
                    Every takeaway meal includes a complimentary packing bag (Rs. 5/- value included with your meal). All dishes are prepared fresh in our central kitchen; please review our allergen notice if you have severe food allergies.
                </p>
            </div>
            <a href="{{ route('website.contact') }}" class="menu-magnetic px-6 py-3 rounded-full border border-[#C9A050]/45 text-[#E6C988] hover:bg-[#C9A050] hover:text-[#051411] text-xs font-semibold uppercase tracking-widest shrink-0 text-center transition-all min-h-[44px] inline-flex items-center justify-center">
                Ask Our Kitchen →
            </a>
        </div>
    </section>
</div>
@endsection
