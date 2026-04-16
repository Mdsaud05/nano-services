<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'AnySolution') }} - Find Trusted Service Professionals</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800|outfit:600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- AlpineJS for animations -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.04);
        }
        .hero-gradient {
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05), transparent 40%),
                        radial-gradient(circle at bottom left, rgba(6, 182, 212, 0.05), transparent 40%);
        }
        .blob {
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: morph 8s ease-in-out infinite both alternate;
        }
        @keyframes morph {
            0%, 100% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
            34% { border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%; }
            67% { border-radius: 100% 60% 60% 100% / 100% 100% 60% 60%; }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-indigo-100 selection:text-indigo-600">

    <x-site.navbar />

    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center justify-center pt-20 overflow-hidden hero-gradient">
        <!-- Animated Background Blobs -->
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-indigo-400/5 rounded-full blur-3xl blob mix-blend-multiply"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-cyan-400/5 rounded-full blur-3xl blob mix-blend-multiply" style="animation-delay: 2s; animation-direction: reverse;"></div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center" x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 100)">
                <div class="inline-block px-4 py-1.5 rounded-full glass-panel text-sm font-bold text-indigo-600 mb-8 transform transition-all duration-1000 translate-y-4 opacity-0 shadow-sm border-white/50" :class="shown ? '!translate-y-0 !opacity-100' : ''">
                    ✨ Elevate Your Service Standards
                </div>
                
                <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight tracking-tight text-slate-900 transform transition-all duration-1000 delay-100 translate-y-4 opacity-0" :class="shown ? '!translate-y-0 !opacity-100' : ''">
                    Expert Solutions, <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-cyan-600 to-emerald-600 decoration-none">At Your Doorstep.</span>
                </h1>
                
                <p class="text-lg md:text-xl text-slate-600 mb-10 max-w-2xl mx-auto leading-relaxed transform transition-all duration-1000 delay-200 translate-y-4 opacity-0" :class="shown ? '!translate-y-0 !opacity-100' : ''">
                    Connect with over 500+ verified professionals. From home repairs to professional consulting, we've got you covered.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 transform transition-all duration-1000 delay-300 translate-y-4 opacity-0" :class="shown ? '!translate-y-0 !opacity-100' : ''">
                    @auth
                        @php
                            $dashboardRoute = 'customer.dashboard';
                            if(auth()->user()->role === 'provider') $dashboardRoute = 'provider.dashboard';
                            if(auth()->user()->role === 'admin') $dashboardRoute = 'admin.dashboard';
                        @endphp
                        <a href="{{ route($dashboardRoute) }}" class="px-10 py-4 w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold shadow-xl shadow-indigo-600/10 transition-all duration-300 text-lg group flex items-center justify-center gap-2">
                            Go to Dashboard
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-10 py-4 w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold shadow-xl shadow-indigo-600/10 transition-all duration-300 text-lg group flex items-center justify-center gap-2">
                            Join Now
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                        <a href="#services" class="px-10 py-4 w-full sm:w-auto bg-white hover:bg-slate-50 text-slate-900 border border-slate-200 rounded-2xl font-bold shadow-sm transition-all duration-300 text-lg">
                            Browse Services
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- Content Sections -->
    <div id="services" class="py-24 bg-white relative overflow-hidden">
        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-black text-slate-900 mb-4 tracking-tight">Popular Services</h2>
                <div class="w-20 h-1.5 bg-indigo-600 mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                @foreach ($categories as $category)
                <a href="{{ route('category.show', $category->slug) }}" class="group bg-slate-50 p-8 rounded-[2.5rem] border border-slate-100 hover:border-indigo-200 transition-all duration-1000 hover:shadow-2xl hover:shadow-indigo-500/10">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-indigo-600 mb-6 shadow-sm group-hover:rotate-12 transition-transform">
                        <i class="fas {{ $category->icon ?? 'fa-tools' }} text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $category->name }}</h3>
                    <p class="text-slate-500 text-sm font-medium">{{ $category->providers_count }}+ Professionals</p>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <section class="py-24 bg-slate-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-12">
                @foreach($stats as $label => $value)
                <div class="text-center">
                    <div class="text-4xl md:text-6xl font-black text-slate-900 mb-2 tracking-tighter">{{ $value }}</div>
                    <div class="text-[10px] items-center justify-center flex font-extrabold uppercase tracking-[0.2em] text-indigo-600/60 p-2 glass-panel rounded-full max-w-[120px] mx-auto border-white">
                        {{ str_replace('_', ' ', $label) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-site.footer />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
