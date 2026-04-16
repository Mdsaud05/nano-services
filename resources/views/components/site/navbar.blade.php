<header
    class="sticky top-0 z-50 border-b border-slate-200/60 bg-white/80 backdrop-blur-xl"
    x-data="{ mobileOpen: false, scrolled: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 })"
    :class="scrolled ? 'shadow-sm' : ''"
    @keydown.window.escape="mobileOpen = false"
>
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8" aria-label="Main">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 group">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-cyan-600 text-sm font-extrabold text-white shadow-md shadow-indigo-600/10 group-hover:scale-110 transition-transform">A</span>
            <span class="text-xl font-extrabold tracking-tight text-slate-900">AnySolution</span>
        </a>

        <div class="hidden items-center gap-8 md:flex">
            <a href="{{ route('home') }}" class="text-sm font-bold text-slate-600 transition hover:text-indigo-600 leading-none">Home</a>
            @auth
                @if(auth()->user()->role === 'customer')
                    <a href="{{ route('customer.services.index') }}" class="text-sm font-bold text-slate-600 transition hover:text-indigo-600 leading-none">My Requests</a>
                    <a href="{{ route('customer.bookings.index') }}" class="text-sm font-bold text-slate-600 transition hover:text-indigo-600 leading-none">Bookings</a>
                    <a href="{{ route('customer.payments.index') }}" class="text-sm font-bold text-slate-600 transition hover:text-indigo-600 leading-none">Payments</a>
                @else
                    <a href="#services" class="text-sm font-bold text-slate-600 transition hover:text-indigo-600 leading-none">Services</a>
                    <a href="#how-it-works" class="text-sm font-bold text-slate-600 transition hover:text-indigo-600 leading-none">How It Works</a>
                @endif
            @else
                <a href="#services" class="text-sm font-bold text-slate-600 transition hover:text-indigo-600 leading-none">Services</a>
                <a href="#how-it-works" class="text-sm font-bold text-slate-600 transition hover:text-indigo-600 leading-none">How It Works</a>
            @endauth
            <a href="{{ route('about') }}" class="text-sm font-bold text-slate-600 transition hover:text-indigo-600 leading-none">About</a>
        </div>

        <div class="hidden md:flex items-center gap-4">
            @auth
                @php
                    $dashboardRoute = null;
                    if (auth()->user()->role === 'admin') {
                        $dashboardRoute = 'admin.dashboard';
                    } elseif (auth()->user()->role === 'provider') {
                        $dashboardRoute = 'provider.dashboard';
                    } elseif (auth()->user()->role === 'customer') {
                        $dashboardRoute = 'customer.dashboard';
                    }
                @endphp
                
                @if($dashboardRoute)
                    <a href="{{ route($dashboardRoute) }}" class="text-sm font-extrabold text-indigo-600 hover:text-indigo-700 transition">Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                    @csrf
                    <button type="submit" class="text-sm font-bold text-slate-400 hover:text-rose-500 transition">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-sm font-extrabold text-slate-700 hover:text-slate-900 transition">Log in</a>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 px-5 py-2.5 text-sm font-bold text-white rounded-xl shadow-lg shadow-indigo-600/10 transition-all">
                    Get Started
                </a>
            @endauth
        </div>

        <button
            type="button"
            class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-500 md:hidden hover:bg-slate-50 transition"
            @click="mobileOpen = !mobileOpen"
            :aria-expanded="mobileOpen"
            aria-controls="mobile-menu"
            aria-label="Toggle menu"
        >
            <svg x-show="!mobileOpen" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            <svg x-show="mobileOpen" x-cloak class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    <div
        id="mobile-menu"
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="border-t border-slate-100 bg-white px-4 py-4 md:hidden shadow-xl shadow-slate-200/50"
    >
        <div class="flex flex-col gap-1">
            <a href="{{ route('home') }}" @click="mobileOpen = false" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Home</a>
            <a href="#services" @click="mobileOpen = false" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Services</a>
            <a href="{{ route('about') }}" @click="mobileOpen = false" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">About</a>
            
            <div class="mt-3 flex flex-col gap-2 border-t border-slate-100 pt-3">
                @auth
                    @if($dashboardRoute)
                        <a href="{{ route($dashboardRoute) }}" class="rounded-lg px-3 py-2.5 text-sm font-bold text-indigo-600 hover:bg-indigo-50">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left rounded-lg px-3 py-2.5 text-sm font-bold text-rose-600 hover:bg-rose-50">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Log in</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-3 py-2.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/10">Get Started</a>
                @endauth
            </div>
        </div>
    </div>
</header>
