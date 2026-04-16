<section class="nano-hero relative h-screen min-h-[100vh] overflow-hidden">
    <div class="absolute inset-0">
        <div id="hero-bg-left" class="absolute inset-0 w-1/2 bg-gradient-to-b from-[#FF9933]/25 via-[#FFC300]/10 to-transparent"></div>
        <div id="hero-bg-right" class="absolute inset-0 w-1/2 right-0 bg-gradient-to-b from-[#00E5FF]/10 via-[#00E5FF]/5 to-transparent"></div>

        <div class="absolute inset-0 bg-[radial-gradient(900px_420px_at_20%_10%,rgba(255,153,51,0.22),transparent_55%),radial-gradient(900px_420px_at_80%_10%,rgba(0,229,255,0.18),transparent_55%)]"></div>

        <!-- Blur waves (JS parallax + CSS slow drift) -->
        <div id="hero-wave" class="hero-wave absolute inset-0 pointer-events-none"></div>

        <!-- Steam (Tiffin side) -->
        <div aria-hidden="true" class="absolute left-0 top-0 w-1/2 h-full pointer-events-none">
            <div class="steam steam-1"></div>
            <div class="steam steam-2"></div>
            <div class="steam steam-3"></div>
        </div>

        <!-- Sparks / wires (Electrical side) -->
        <div aria-hidden="true" class="absolute right-0 top-0 w-1/2 h-full pointer-events-none">
            <svg class="hero-wire absolute inset-0 w-full h-full" viewBox="0 0 800 600" preserveAspectRatio="none">
                <defs>
                    <filter id="heroGlow">
                        <feGaussianBlur stdDeviation="3" result="blur" />
                        <feMerge>
                            <feMergeNode in="blur"/>
                            <feMergeNode in="SourceGraphic"/>
                        </feMerge>
                    </filter>
                </defs>
                <path id="heroWirePath" d="M0,120 C140,260 280,60 420,200 C560,340 660,160 800,260"
                      fill="none" stroke="rgba(0,229,255,0.85)" stroke-width="3" stroke-linecap="round" filter="url(#heroGlow)" />
                <path d="M0,150 C160,280 280,100 430,220 C560,330 680,170 800,280"
                      fill="none" stroke="rgba(0,229,255,0.35)" stroke-width="2" stroke-linecap="round" />
            </svg>
            <div class="hero-spark hero-spark-1"></div>
            <div class="hero-spark hero-spark-2"></div>
            <div class="hero-spark hero-spark-3"></div>
        </div>
    </div>

    <div class="relative z-10 h-full flex items-center">
        <div class="mx-auto max-w-6xl px-4 w-full">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <div>
                    <div class="flex flex-wrap gap-3">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/10 bg-white/5 backdrop-blur text-white/80">
                            <span class="text-[#FFC300] font-black">🍱</span>
                            AnySolution Tiffin
                        </span>
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-white/10 bg-white/5 backdrop-blur text-white/80">
                            <span class="text-[#00E5FF] font-black">⚡</span>
                            AnySolution Electrical
                        </span>
                    </div>

                    <h1 class="mt-6 text-4xl sm:text-5xl leading-tight font-semibold">
                        Daily Needs. <br />
                        Premium Experience.
                    </h1>

                    <p class="mt-5 text-white/75 max-w-xl">
                        One premium brand. Two essential services—designed for comfort, safety, and cinematic quality.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3 sm:items-center">
                        <a href="#tiffin"
                           class="nano-cta inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/10 px-6 py-4 font-semibold hover:bg-white/15 transition">
                            Explore Services
                            <span class="ml-2">→</span>
                        </a>
                        <a href="#immersive"
                           class="nano-cta inline-flex items-center justify-center rounded-2xl border border-white/10 bg-transparent px-6 py-4 font-semibold hover:bg-white/5 transition">
                            Watch Immersion
                        </a>
                    </div>

                    <div class="mt-8 text-xs text-white/55 tracking-wide">
                        Scroll to reveal scrollytelling animations on both sides.
                    </div>
                </div>

                <div class="hidden lg:block">
                    <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur p-6">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-3xl border border-white/10 bg-white/5 flex items-center justify-center">
                                <span class="text-2xl">✨</span>
                            </div>
                            <div>
                                <div class="font-semibold text-lg">Cinematic Scroll</div>
                                <div class="text-sm text-white/65">GSAP + ScrollTrigger + Canvas</div>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-2 gap-4">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <div class="text-[#FFC300] font-black text-sm tracking-widest">TIFFIN</div>
                                <div class="mt-2 text-white/75 text-sm">Camera enters food</div>
                                <div class="mt-1 text-white/60 text-xs">Rice landscape + Dal flow</div>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <div class="text-[#00E5FF] font-black text-sm tracking-widest">ELECTRICAL</div>
                                <div class="mt-2 text-white/75 text-sm">Wire & glow pulses</div>
                                <div class="mt-1 text-white/60 text-xs">Icons appear with power</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-3 text-xs text-white/55 tracking-widest">
                <span class="w-8 h-[2px] bg-white/20 rounded-full"></span>
                <span>SCROLL</span>
                <span class="w-8 h-[2px] bg-white/20 rounded-full"></span>
            </div>
        </div>
    </div>
</section>

