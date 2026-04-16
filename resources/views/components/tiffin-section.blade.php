<section id="tiffin" class="relative bg-[#0D0D0D] overflow-hidden">
    <div class="absolute inset-0 pointer-events-none"
         style="background: radial-gradient(950px 420px at 25% 0%, rgba(255,153,51,0.20), transparent 60%);"></div>

    <div class="relative mx-auto max-w-6xl px-4">
        <div class="pt-20 pb-8">
            <p class="text-sm tracking-widest text-white/60">SCROLLYTELLING • ANYSOLUTION TIFFIN</p>
            <h2 class="mt-3 text-3xl sm:text-4xl font-semibold">
                Camera enters food. Rice becomes landscape.
            </h2>
            <p class="mt-4 text-white/70 max-w-2xl">
                Empty to full assembly—rice, dal flow, and layered roti stacking.
            </p>
        </div>
    </div>

    <div class="relative h-[240vh]">
        <div class="relative mx-auto max-w-6xl px-4 w-full pt-20">
            <div class="grid lg:grid-cols-2 gap-10 items-start">
                <div class="tiffin-pin relative flex items-center justify-center">
                    <div class="tiffin-viewport">
                        <div id="tiffin-camera" class="tiffin-camera">
                            <canvas id="tiffin-canvas" class="tiffin-canvas"></canvas>

                            <!-- Mobile/Reduced-motion fallback -->
                            <img
                                id="tiffin-img-empty"
                                class="tiffin-food tiffin-food-empty tiffin-fallback"
                                src="{{ asset('images/tiffin/tiffin-empty.jpg') }}"
                                alt="AnySolution tiffin empty"
                            />
                            <img
                                id="tiffin-img-ingredients"
                                class="tiffin-food tiffin-food-ingredients tiffin-fallback"
                                src="{{ asset('images/tiffin/tiffin-ingredients.jpg') }}"
                                alt="AnySolution tiffin ingredients"
                            />
                            <img
                                id="tiffin-img-full"
                                class="tiffin-food tiffin-food-full tiffin-fallback"
                                src="{{ asset('images/tiffin/tiffin-full.jpg') }}"
                                alt="AnySolution tiffin full"
                            />
                        </div>
                        <div class="tiffin-glow"></div>
                    </div>
                </div>

                <div class="relative tiffin-text">
                    <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur p-6">
                        <div class="flex items-center gap-3">
                            <span class="w-11 h-11 rounded-2xl border border-[#FF9933]/35 bg-[#FF9933]/15 flex items-center justify-center text-2xl">
                                🍛
                            </span>
                            <div>
                                <div class="font-semibold text-lg">Empty → Ingredients → Full AnySolution Tiffin</div>
                                <div class="text-sm text-white/65">Move through the scroll timeline.</div>
                            </div>
                        </div>

                        <div class="mt-6 space-y-4">
                            <div id="tiffin-label-empty" class="tiffin-step opacity-0 translate-y-3">
                                <div class="text-white/70 font-semibold">Empty</div>
                                <div class="text-sm text-white/55">Bowl waiting.</div>
                            </div>
                            <div id="tiffin-label-ingredients" class="tiffin-step opacity-0 translate-y-3">
                                <div class="text-[#FFC300] font-semibold">Ingredients</div>
                                <div class="text-sm text-white/55">Rice + dal come alive.</div>
                            </div>
                            <div id="tiffin-label-full" class="tiffin-step opacity-0 translate-y-3">
                                <div class="text-white font-semibold">Full Assembly</div>
                                <div class="text-sm text-white/55">Roti layers complete the look.</div>
                            </div>
                        </div>

                        <div class="mt-7 flex flex-wrap gap-2">
                            <span class="text-xs px-3 py-1 rounded-full bg-[#FF9933]/15 border border-[#FF9933]/25 text-[#FFC300] font-semibold">Saffron warmth</span>
                            <span class="text-xs px-3 py-1 rounded-full bg-[#FFC300]/10 border border-[#FFC300]/20 text-white/70 font-semibold">Curry glow</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

