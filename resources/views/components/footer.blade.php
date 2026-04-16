@php
    $brand = 'AnySolution';
@endphp

<footer id="footer" class="relative z-[60] bg-[#0D0D0D] pt-16 pb-10 border-t border-white/10">
    <div class="mx-auto max-w-6xl px-4">
        <div class="grid md:grid-cols-3 gap-10">
            <div>
                <div class="flex items-center gap-3">
                    <span class="w-11 h-11 rounded-2xl border border-white/10 bg-white/5 flex items-center justify-center">
                        <span class="text-[#FFC300] font-black">AS</span>
                    </span>
                    <div>
                        <div class="font-semibold text-lg">{{ $brand }}</div>
                        <div class="text-xs text-white/60">Daily needs. Premium experience.</div>
                    </div>
                </div>
                <p class="mt-4 text-white/70 max-w-sm">
                    AnySolution Tiffin delivers warm comfort with premium hygiene. AnySolution Electrical delivers safe wiring and fast fixes.
                </p>

                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="#tiffin" class="text-xs px-3 py-1 rounded-full border border-white/10 bg-white/5 text-white/70 hover:text-white transition">Tiffin</a>
                    <a href="#electrical" class="text-xs px-3 py-1 rounded-full border border-white/10 bg-white/5 text-white/70 hover:text-white transition">Electrical</a>
                    <a href="#booking" class="text-xs px-3 py-1 rounded-full border border-white/10 bg-white/5 text-white/70 hover:text-white transition">Booking</a>
                </div>
            </div>

            <div>
                <h3 class="text-sm tracking-widest text-white/60">LINKS</h3>
                <div class="mt-4 flex flex-col gap-3">
                    <a href="#tiffin-details" class="text-white/70 hover:text-white transition text-sm font-semibold">Tiffin Details</a>
                    <a href="#electrical-details" class="text-white/70 hover:text-white transition text-sm font-semibold">Electrical Details</a>
                    <a href="#immersive" class="text-white/70 hover:text-white transition text-sm font-semibold">Immersive Experience</a>
                    <a href="#booking" class="text-white/70 hover:text-white transition text-sm font-semibold">Book Now</a>
                    <a href="{{ route('login') }}" class="text-white/70 hover:text-white transition text-sm font-semibold">Login</a>
                </div>
            </div>

            <div>
                <h3 class="text-sm tracking-widest text-white/60">NEWSLETTER</h3>
                <form method="POST" action="{{ route('newsletter.store') }}" class="mt-4">
                    @csrf
                    <label class="text-xs text-white/60">Email</label>
                    <input type="email" name="email" required
                           placeholder="you@example.com"
                           class="mt-2 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#FFC300]/40" />
                    <button type="submit"
                            class="mt-3 w-full rounded-2xl border border-[#FFC300]/40 bg-[#FFC300]/15 py-3 text-sm font-semibold hover:bg-[#FFC300]/20 transition">
                        Subscribe
                    </button>
                </form>

                <div class="mt-8">
                    <h3 class="text-sm tracking-widest text-white/60">CONTACT</h3>
                    <form method="POST" action="{{ route('contact.store') }}" class="mt-4">
                        @csrf
                        <div class="grid gap-3">
                            <div>
                                <label class="text-xs text-white/60">Name</label>
                                <input type="text" name="name" required
                                       placeholder="Your name"
                                       class="mt-2 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#FFC300]/40" />
                            </div>
                            <div>
                                <label class="text-xs text-white/60">Email</label>
                                <input type="email" name="email" required
                                       placeholder="you@example.com"
                                       class="mt-2 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#FFC300]/40" />
                            </div>
                            <div>
                                <label class="text-xs text-white/60">Message</label>
                                <textarea name="message" required rows="3"
                                          placeholder="Tell us what you need..."
                                          class="mt-2 w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#FFC300]/40"></textarea>
                            </div>
                        </div>
                        <button type="submit"
                                class="mt-3 w-full rounded-2xl border border-white/10 bg-white/10 py-3 text-sm font-semibold hover:bg-white/15 transition">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="mt-12 pt-8 border-t border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="text-sm text-white/60">
                © {{ date('Y') }} AnySolution. All rights reserved.
            </div>
            <div class="text-xs text-white/50">
                Build with Blade + Tailwind + Alpine + GSAP.
            </div>
        </div>
    </div>
</footer>

