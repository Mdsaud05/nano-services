<section class="relative overflow-hidden bg-slate-100/80 py-14 sm:py-16" aria-label="Featured offers">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-orange-600">Featured</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Deals & highlights</h2>
            </div>
            <div class="flex gap-2">
                <button
                    type="button"
                    class="flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700"
                    aria-label="Scroll left"
                    @click="$refs.track.scrollBy({ left: -320, behavior: 'smooth' })"
                >
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <button
                    type="button"
                    class="flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-700"
                    aria-label="Scroll right"
                    @click="$refs.track.scrollBy({ left: 320, behavior: 'smooth' })"
                >
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>

        <div
            x-data="{
                timer: null,
                stop() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                start() {
                    this.stop();
                    this.timer = setInterval(() => {
                        const el = this.$refs.track;
                        if (!el) return;
                        const max = el.scrollWidth - el.clientWidth;
                        if (el.scrollLeft >= max - 4) {
                            el.scrollTo({ left: 0, behavior: 'smooth' });
                        } else {
                            el.scrollBy({ left: 300, behavior: 'smooth' });
                        }
                    }, 4800);
                },
            }"
            x-init="start()"
            @mouseenter="stop()"
            @mouseleave="start()"
            class="relative"
        >
            <div
                x-ref="track"
                class="scrollbar-hide flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2"
                style="-webkit-overflow-scrolling: touch;"
            >
                <div class="w-[min(100%,320px)] shrink-0 snap-start sm:w-[360px]">
                    <div class="h-full rounded-2xl border border-white/20 bg-gradient-to-br from-amber-500 via-orange-500 to-red-500 p-8 text-white shadow-xl shadow-orange-500/20">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 backdrop-blur">
                            <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 0 0 .495-7.468 5.99 5.99 0 0 0-1.925 3.546 5.974 5.974 0 0 1-2.133-1A3.75 3.75 0 0 0 12 18Z" />
                            </svg>
                        </div>
                        <h3 class="mt-6 text-2xl font-extrabold tracking-tight">Best Tiffin Deals</h3>
                        <p class="mt-2 text-sm text-white/90">Fresh home-style meals. Weekly plans & first-order offers from top kitchens near you.</p>
                        <span class="mt-6 inline-flex items-center text-sm font-bold">Explore tiffin →</span>
                    </div>
                </div>
                <div class="w-[min(100%,320px)] shrink-0 snap-start sm:w-[360px]">
                    <div class="h-full rounded-2xl border border-white/20 bg-gradient-to-br from-slate-800 via-indigo-800 to-violet-700 p-8 text-white shadow-xl shadow-indigo-900/30">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15 backdrop-blur">
                            <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5 10.5 6.75l4.5 4.5L20.25 4.5M6 19.5h12" />
                            </svg>
                        </div>
                        <h3 class="mt-6 text-2xl font-extrabold tracking-tight">Expert Electricians</h3>
                        <p class="mt-2 text-sm text-indigo-100">Certified pros for repairs, installs & safety checks — book a slot in minutes.</p>
                        <span class="mt-6 inline-flex items-center text-sm font-bold">Book electrical →</span>
                    </div>
                </div>
                <div class="w-[min(100%,320px)] shrink-0 snap-start sm:w-[360px]">
                    <div class="h-full rounded-2xl border border-emerald-200/40 bg-gradient-to-br from-emerald-600 to-teal-600 p-8 text-white shadow-xl shadow-emerald-600/25">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/20 backdrop-blur">
                            <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </div>
                        <h3 class="mt-6 text-2xl font-extrabold tracking-tight">Verified on AnySolution</h3>
                        <p class="mt-2 text-sm text-emerald-50">Providers are vetted so you get reliable service every time.</p>
                        <span class="mt-6 inline-flex items-center text-sm font-bold">Learn more →</span>
                    </div>
                </div>
                <div class="w-[min(100%,320px)] shrink-0 snap-start sm:w-[360px]">
                    <div class="h-full rounded-2xl border border-slate-200 bg-white p-8 shadow-lg">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                            <svg class="h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <h3 class="mt-6 text-2xl font-extrabold tracking-tight text-slate-900">Same-day slots</h3>
                        <p class="mt-2 text-sm text-slate-600">Emergency electrical help & express tiffin — when you are in a hurry.</p>
                        <a href="#services" class="mt-6 inline-flex items-center text-sm font-bold text-orange-600">View services →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
