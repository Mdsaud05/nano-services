<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: true }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AnySolution') }} - Provider Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|outfit:600,700,800&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emerald: { 50: '#ecfdf5', 100: '#d1fae5', 500: '#10b981', 600: '#059669', 700: '#047857' },
                        slate: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 800: '#1e293b', 900: '#0f172a' }
                    },
                    fontFamily: {
                        inter: ['Inter', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer base {
            body { @apply bg-slate-50 text-slate-900 antialiased font-inter; }
            h1, h2, h3, h4, h5, h6 { @apply font-outfit; }
        }
        @layer components {
            .glass-panel {
                @apply bg-white/70 backdrop-blur-xl border border-white shadow-xl shadow-slate-200/40;
            }
            .nav-link {
                @apply flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 transition-all duration-200 font-semibold;
            }
            .nav-link-active {
                @apply bg-emerald-50 text-emerald-600 border border-emerald-100 shadow-sm;
            }
            .stat-card {
                @apply glass-panel p-6 rounded-2xl border-slate-100 hover:border-emerald-200 transition-all hover:shadow-2xl hover:shadow-emerald-500/5;
            }
            .btn-emerald {
                @apply bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-emerald-600/10 transition-all duration-300 active:scale-95;
            }
        }
    </style>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="overflow-x-hidden">
    <div class="fixed inset-0 -z-10 pointer-events-none" style="background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.03), transparent 50%);"></div>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside 
            class="fixed inset-y-0 left-0 bg-white border-r border-slate-200 transition-all duration-300 z-50 overflow-y-auto"
            :class="sidebarOpen ? 'w-64' : 'w-20'"
        >
            <div class="p-6 flex items-center" :class="sidebarOpen ? 'justify-between' : 'justify-center'">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group" x-show="sidebarOpen">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-600 to-teal-600 text-sm font-extrabold text-white shadow-lg shadow-emerald-600/20">P</span>
                    <span class="text-lg font-bold tracking-tight text-slate-900">Provider</span>
                </a>
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-400 hover:text-emerald-600 p-1.5 rounded-lg hover:bg-slate-50">
                    <i class="fas" :class="sidebarOpen ? 'fa-angle-left' : 'fa-angle-right'"></i>
                </button>
            </div>

            <nav class="px-4 mt-6 space-y-1">
                <a href="{{ route('provider.dashboard') }}" class="nav-link {{ request()->routeIs('provider.dashboard') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Dashboard</span>
                </a>
                <a href="{{ route('provider.bookings.index') }}" class="nav-link {{ request()->routeIs('provider.bookings.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>My Bookings</span>
                </a>
                <a href="{{ route('provider.earnings.index') }}" class="nav-link {{ request()->routeIs('provider.earnings.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-indian-rupee-sign w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Earnings</span>
                </a>
                <a href="{{ route('provider.availability.index') }}" class="nav-link {{ request()->routeIs('provider.availability.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-clock w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Availability</span>
                </a>

                <div class="pt-6 pb-2 px-4" x-show="sidebarOpen" x-cloak>
                    <span class="text-[10px] uppercase font-extrabold tracking-widest text-slate-400">Grow Business</span>
                </div>

                <a href="{{ route('provider.services.index') }}" class="nav-link {{ request()->routeIs('provider.services.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-search w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Browse Requests</span>
                </a>
                <a href="{{ route('provider.proposals.index') }}" class="nav-link {{ request()->routeIs('provider.proposals.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-file-alt w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>My Proposals</span>
                </a>

                <div class="pt-6 pb-2 px-4" x-show="sidebarOpen" x-cloak>
                    <span class="text-[10px] uppercase font-extrabold tracking-widest text-slate-400">Account</span>
                </div>

                <a href="{{ route('provider.profile.index') }}" class="nav-link {{ request()->routeIs('provider.profile.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-user w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Profile</span>
                </a>
                <a href="{{ route('provider.settings.index') }}" class="nav-link {{ request()->routeIs('provider.settings.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-cog w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Settings</span>
                </a>
            </nav>

            <div class="absolute bottom-0 left-0 w-full p-4 border-t border-slate-100 bg-white">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-full text-rose-600 hover:bg-rose-50 hover:text-rose-700">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span x-show="sidebarOpen" x-cloak>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main 
            class="flex-1 transition-all duration-300"
            :class="sidebarOpen ? 'ml-64' : 'ml-20'"
        >
            <nav class="sticky top-0 z-40 bg-white/80 backdrop-blur-xl border-b border-slate-200 px-8 py-4 flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">@yield('title', 'Dashboard')</h2>
                    <p class="text-[10px] text-emerald-600 font-extrabold uppercase tracking-widest hidden md:block">Active Provider Node</p>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] text-slate-400 font-extrabold uppercase tracking-widest">Pro Provider</p>
                        </div>
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-600 shadow-lg shadow-emerald-600/10 border border-white flex items-center justify-center font-black text-white text-xs">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </nav>

            <div class="p-8 max-w-7xl mx-auto">
                @if(session('success'))
                    <div class="glass-panel border-emerald-100 bg-emerald-50/50 text-emerald-700 p-4 rounded-xl mb-8 flex items-center gap-3 animate-fade-in shadow-sm">
                        <i class="fas fa-check-circle text-emerald-500"></i>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                <div class="animate-fade-up">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
