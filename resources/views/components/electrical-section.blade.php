<section id="electrical" class="relative bg-[#0D0D0D] overflow-hidden">
    <div class="absolute inset-0 pointer-events-none"
         style="background: radial-gradient(950px 420px at 75% 0%, rgba(0,229,255,0.18), transparent 60%);"></div>

    <div class="relative mx-auto max-w-6xl px-4">
        <div class="pt-20 pb-8">
            <p class="text-sm tracking-widest text-white/60">SCROLLYTELLING • ANYSOLUTION ELECTRICAL</p>
            <h2 class="mt-3 text-3xl sm:text-4xl font-semibold">
                Wire flows. Electricity pulses. Tools appear in sequence.
            </h2>
            <p class="mt-4 text-white/70 max-w-2xl">
                Electricity pulses across the screen with icon reveals for fan, switch, wiring and repair.
            </p>
        </div>
    </div>

    <div class="relative h-[240vh]">
        <div class="relative mx-auto max-w-6xl px-4 w-full pt-20">
            <div class="grid lg:grid-cols-2 gap-10 items-start">
                <div class="relative">
                    <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur p-6 electrical-text">
                        <div class="flex items-center gap-3">
                            <span class="w-11 h-11 rounded-2xl border border-[#00E5FF]/35 bg-[#00E5FF]/15 flex items-center justify-center text-2xl">
                                ⚡
                            </span>
                            <div>
                                <div class="font-semibold text-lg">Electric Flow Sequence (AnySolution)</div>
                                <div class="text-sm text-white/65">Glow intensifies as you scroll.</div>
                            </div>
                        </div>

                        <div class="mt-6 space-y-3">
                            <div id="electrical-label-wire" class="flex items-center gap-3 electrical-step opacity-0 translate-y-2">
                                <span class="w-2 h-2 rounded-full bg-[#00E5FF] opacity-80"></span>
                                <span class="text-sm text-white/70 font-semibold">Step 1: Wire flow</span>
                            </div>
                            <div id="electrical-label-spark" class="flex items-center gap-3 electrical-step opacity-0 translate-y-2">
                                <span class="w-2 h-2 rounded-full bg-[#00E5FF] opacity-60"></span>
                                <span class="text-sm text-white/70 font-semibold">Step 2: Spark pulse</span>
                            </div>
                            <div id="electrical-label-explosion" class="flex items-center gap-3 electrical-step opacity-0 translate-y-2">
                                <span class="w-2 h-2 rounded-full bg-[#00E5FF] opacity-40"></span>
                                <span class="text-sm text-white/70 font-semibold">Step 3: Explosion repair</span>
                            </div>
                        </div>

                        <div class="mt-7 flex flex-wrap gap-2">
                            <span class="text-xs px-3 py-1 rounded-full bg-[#00E5FF]/15 border border-[#00E5FF]/25 text-[#00E5FF] font-semibold">Electric Blue</span>
                            <span class="text-xs px-3 py-1 rounded-full bg-white/5 border border-white/10 text-white/70 font-semibold">Dark Black</span>
                        </div>
                    </div>
                </div>

                <div class="electrical-pin relative flex items-center justify-center">
                    <div class="electrical-viewport">
                        <canvas id="electrical-canvas" class="electrical-canvas"></canvas>

                        <div class="electrical-images" aria-hidden="true">
                            <img id="electrical-img-wire"
                                 class="electrical-food electrical-food-wire electrical-fallback"
                                 src="{{ asset('images/electrical/electrical-wire.jpg') }}"
                                 alt="AnySolution electrical wire"
                            />
                            <img id="electrical-img-pulse"
                                 class="electrical-food electrical-food-pulse electrical-fallback"
                                 src="{{ asset('images/electrical/electrical-pulse.jpg') }}"
                                 alt="AnySolution electrical pulse"
                            />
                            <img id="electrical-img-repair"
                                 class="electrical-food electrical-food-repair electrical-fallback"
                                 src="{{ asset('images/electrical/electrical-repair.jpg') }}"
                                 alt="AnySolution electrical repair"
                            />
                        </div>

                        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 800 600" preserveAspectRatio="none">
                            <defs>
                                <filter id="wireGlow">
                                    <feGaussianBlur stdDeviation="3.5" result="blur" />
                                    <feMerge>
                                        <feMergeNode in="blur"/>
                                        <feMergeNode in="SourceGraphic"/>
                                    </feMerge>
                                </filter>
                            </defs>
                            <path id="electrical-wire-path"
                                  d="M40,160 C170,260 300,60 430,205 C565,355 655,170 760,240"
                                  fill="none"
                                  stroke="rgba(0,229,255,0.95)"
                                  stroke-width="4"
                                  stroke-linecap="round"
                                  filter="url(#wireGlow)"/>
                            <path d="M40,190 C190,285 320,95 440,230 C560,345 680,195 760,270"
                                  fill="none"
                                  stroke="rgba(0,229,255,0.20)"
                                  stroke-width="3"
                                  stroke-linecap="round"/>
                        </svg>

                        <div id="electrical-glow" class="electrical-glow"></div>

                        <div class="electrical-icons">
                            <div id="icon-fan" class="electrical-icon">
                                <div class="electrical-icon-box">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 12a9 9 0 0 0-9-9" />
                                        <path d="M12 3a9 9 0 0 0-9 9" />
                                        <path d="M3 12a9 9 0 0 0 9 9" />
                                        <path d="M12 21a9 9 0 0 0 9-9" />
                                        <path d="M12 8v4" />
                                        <path d="M12 12l3 3" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-xs text-white/70 font-semibold">Fan</div>
                            </div>

                            <div id="icon-switch" class="electrical-icon">
                                <div class="electrical-icon-box">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 18h6" />
                                        <path d="M10 14h4" />
                                        <path d="M12 2v12" />
                                        <path d="M7 7h10" />
                                        <path d="M5 12c1.5 0 2.5-1 3.2-2" />
                                        <path d="M19 12c-1.5 0-2.5-1-3.2-2" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-xs text-white/70 font-semibold">Switch</div>
                            </div>

                            <div id="icon-wiring" class="electrical-icon">
                                <div class="electrical-icon-box">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M8 14l-2 2 2 2" />
                                        <path d="M16 10l2-2-2-2" />
                                        <path d="M7 17l10-10" />
                                        <path d="M7 7l10 10" opacity="0.2"/>
                                    </svg>
                                </div>
                                <div class="mt-2 text-xs text-white/70 font-semibold">Wiring</div>
                            </div>

                            <div id="icon-repair" class="electrical-icon">
                                <div class="electrical-icon-box">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14.5 6.5l3 3" />
                                        <path d="M12 9l3-3" />
                                        <path d="M3 21l6-6" />
                                        <path d="M7 17l-1 4 4-1" />
                                        <path d="M15 3l6 6" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-xs text-white/70 font-semibold">Repair</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

