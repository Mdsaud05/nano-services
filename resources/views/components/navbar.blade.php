@php
    $brand = 'AnySolution';
@endphp

<div class="nano-navbar fixed top-0 left-0 right-0 z-[70]">
    <div class="mx-auto max-w-7xl px-4">
        <div x-data="{ open: false }" class="relative">
            <div class="flex items-center justify-between h-[86px]">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="w-11 h-11 rounded-2xl border border-white/10 bg-white/5 backdrop-blur flex items-center justify-center">
                        <span class="text-[#FFC300] font-black">AS</span>
                    </span>
                    <div class="leading-tight">
                        <div class="font-semibold text-base sm:text-lg">{{ $brand }}</div>
                            <div class="text-xs text-white/60">AnySolution Tiffin + AnySolution Electrical</div>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-7">
                    <a href="#tiffin" class="text-sm font-semibold text-white/70 hover:text-white transition">Tiffin</a>
                    <a href="#electrical" class="text-sm font-semibold text-white/70 hover:text-white transition">Electrical</a>
                    <a href="#booking" class="text-sm font-semibold text-white/70 hover:text-white transition">Booking</a>
                    <a href="#footer" class="text-sm font-semibold text-white/70 hover:text-white transition">Contact</a>
                </div>

                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <a href="{{ route('profile.edit') }}" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold hover:bg-white/10 transition">
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold hover:bg-white/10 transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold hover:bg-white/10 transition">
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="rounded-2xl border border-white/10 bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/15 transition">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>

                <button type="button" class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-2xl border border-white/10 bg-white/5"
                        @click="open = !open" aria-label="Open menu">
                    <span class="text-white/80 font-semibold" x-text="open ? '×' : '≡'"></span>
                </button>
            </div>

            <div x-show="open" x-cloak class="md:hidden pb-5">
                <div class="rounded-3xl border border-white/10 bg-[#0D0D0D]/80 backdrop-blur p-4">
                    <div class="flex flex-col gap-3">
                        <a href="#tiffin" @click="open=false" class="text-sm font-semibold text-white/70 hover:text-white transition">Tiffin</a>
                        <a href="#electrical" @click="open=false" class="text-sm font-semibold text-white/70 hover:text-white transition">Electrical</a>
                        <a href="#booking" @click="open=false" class="text-sm font-semibold text-white/70 hover:text-white transition">Booking</a>
                        <a href="#footer" @click="open=false" class="text-sm font-semibold text-white/70 hover:text-white transition">Contact</a>
                    </div>

                    <div class="mt-5 border-t border-white/10 pt-4">
                        @auth
                            <a href="{{ route('profile.edit') }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold hover:bg-white/10 transition text-center">
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                                @csrf
                                <button type="submit" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold hover:bg-white/10 transition">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold hover:bg-white/10 transition text-center">
                                Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="block mt-3 rounded-2xl border border-white/10 bg-white/10 px-4 py-2 text-sm font-semibold hover:bg-white/15 transition text-center">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="absolute inset-0 -z-10 bg-[#0D0D0D]/60 backdrop-blur border-b border-white/10"></div>
</div>

