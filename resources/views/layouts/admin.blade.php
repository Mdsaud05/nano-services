@php use App\Models\ServiceRequest; @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ sidebarOpen: true }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AnySolution Admin') }}</title>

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
                        indigo: { 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca' },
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
                @apply flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition-all duration-200 font-semibold;
            }
            .nav-link-active {
                @apply bg-indigo-50 text-indigo-600 border border-indigo-100 shadow-sm;
            }
            .admin-card {
                @apply glass-panel p-6 rounded-2xl border-slate-100 hover:border-indigo-200 transition-all hover:shadow-2xl hover:shadow-indigo-500/5;
            }
        }
    </style>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="overflow-x-hidden">
    <!-- Background Gradient -->
    <div class="fixed inset-0 -z-10 pointer-events-none" style="background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.03), transparent 50%);"></div>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside 
            class="fixed inset-y-0 left-0 bg-white border-r border-slate-200 transition-all duration-300 z-50 overflow-y-auto"
            :class="sidebarOpen ? 'w-64' : 'w-20'"
        >
            <div class="p-6 flex items-center" :class="sidebarOpen ? 'justify-between' : 'justify-center'">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 group" x-show="sidebarOpen">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-600 to-cyan-600 text-sm font-extrabold text-white shadow-lg shadow-indigo-600/20">A</span>
                    <span class="text-lg font-bold tracking-tight text-slate-900">AnySolution</span>
                </a>
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-400 hover:text-indigo-600 p-1.5 rounded-lg hover:bg-slate-50">
                    <i class="fas" :class="sidebarOpen ? 'fa-angle-left' : 'fa-angle-right'"></i>
                </button>
            </div>

            <nav class="px-4 mt-6 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Users</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-tags w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Categories</span>
                </a>
                
                <div class="pt-6 pb-2 px-4" x-show="sidebarOpen" x-cloak>
                    <span class="text-[10px] uppercase font-extrabold tracking-widest text-slate-400">Operations</span>
                </div>

                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-clipboard-list w-5"></i>
                    <span x-show="sidebarOpen" x-cloak class="flex-1">Service Requests</span>
                    @php $openCount = ServiceRequest::where('status', 'open')->count(); @endphp
                    @if($openCount > 0)
                        <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-1.5 py-0.5 rounded-full" x-show="sidebarOpen" x-cloak>{{ $openCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.providers.index') }}" class="nav-link {{ request()->routeIs('admin.providers.index') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-user-tie w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Providers</span>
                </a>
                <a href="{{ route('admin.providers.pending') }}" class="nav-link {{ request()->routeIs('admin.providers.pending') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-clock w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Verification</span>
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Bookings</span>
                </a>
                <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-indian-rupee-sign w-5"></i>
                    <span x-show="sidebarOpen" x-cloak>Payments</span>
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
                <h2 class="text-xl font-bold text-slate-800">Admin Control Center</h2>
                <div class="flex items-center gap-4">
                    <button class="text-slate-400 hover:text-indigo-600 p-2 relative">
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-rose-500 rounded-full border-2 border-white"></span>
                    </button>
                    <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-cyan-600 shadow-lg shadow-indigo-600/10 flex items-center justify-center text-white font-extrabold text-xs">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <span class="text-sm font-bold text-slate-700 hidden sm:block">{{ Auth::user()->name }}</span>
                </div>
            </nav>

            <div class="p-8 max-w-7xl mx-auto">
                @if(session('success'))
                    <div class="glass-panel border-emerald-100 bg-emerald-50/50 text-emerald-700 p-4 rounded-xl mb-8 flex items-center gap-3 animate-fade-in shadow-sm">
                        <i class="fas fa-check-circle text-emerald-500"></i>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="glass-panel border-rose-100 bg-rose-50/50 text-rose-700 p-4 rounded-xl mb-8 flex items-center gap-3 animate-fade-in shadow-sm">
                        <i class="fas fa-exclamation-circle text-rose-500"></i>
                        <span class="font-semibold">{{ session('error') }}</span>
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