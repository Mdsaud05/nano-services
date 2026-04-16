<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Nano-Services') }} - Professional On-Demand Services</title>
    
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
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.08), transparent 40%),
                        radial-gradient(circle at bottom left, rgba(6, 182, 212, 0.08), transparent 40%);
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
    <section class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden hero-gradient">
        <!-- Animated Background Blobs -->
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-indigo-400/10 rounded-full blur-3xl blob mix-blend-multiply"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-cyan-400/10 rounded-full blur-3xl blob mix-blend-multiply" style="animation-delay: 2s; animation-direction: reverse;"></div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center" x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 100)">
                <div class="inline-block px-4 py-1.5 rounded-full glass-panel text-sm font-bold text-indigo-600 mb-8 transform transition-all duration-1000 translate-y-4 opacity-0" :class="shown ? '!translate-y-0 !opacity-100' : ''">
                    ✨ The New Standard for Local Services
                </div>
                
                <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight tracking-tight text-slate-900 transform transition-all duration-1000 delay-100 translate-y-4 opacity-0" :class="shown ? '!translate-y-0 !opacity-100' : ''">
                    Expert Services, <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-cyan-600 to-emerald-600 drop-shadow-sm">On Demand.</span>
                </h1>
                
                <p class="text-lg md:text-xl text-slate-600 mb-10 max-w-2xl mx-auto leading-relaxed transform transition-all duration-1000 delay-200 translate-y-4 opacity-0" :class="shown ? '!translate-y-0 !opacity-100' : ''">
                    Connect with highly skilled, verified professionals in your area. Fast booking, secure payments, and premium service quality guaranteed.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 transform transition-all duration-1000 delay-300 translate-y-4 opacity-0" :class="shown ? '!translate-y-0 !opacity-100' : ''">
                    @auth
                        @if(auth()->user()->role === 'customer')
                            <div class="flex flex-col items-center gap-8">
                                <a href="{{ route('customer.dashboard') }}" class="px-10 py-4 w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold shadow-xl shadow-indigo-600/20 hover:shadow-indigo-600/30 transition-all duration-300 text-lg group flex items-center justify-center gap-2">
                                    Manage Your Services
                                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </a>
                                
                                <div class="flex flex-wrap justify-center gap-6 animate-fade-in opacity-0" style="animation: fadeIn 1s 0.8s forwards;">
                                    <div class="px-6 py-3 rounded-2xl glass-panel text-xs font-bold uppercase tracking-widest text-slate-600 flex items-center gap-3 border-indigo-100">
                                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                                        <span>0 Active Requests</span>
                                    </div>
                                    <div class="px-6 py-3 rounded-2xl glass-panel text-xs font-bold uppercase tracking-widest text-slate-600 flex items-center gap-3 border-indigo-100">
                                        <i class="fas fa-calendar-alt text-indigo-500"></i>
                                        <span>0 Scheduled</span>
                                    </div>
                                </div>
                            </div>
                        @elseif(auth()->user()->role === 'provider')
                            <a href="{{ route('provider.dashboard') }}" class="px-10 py-4 w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-bold shadow-xl shadow-emerald-600/20 transition-all duration-300 text-lg group flex items-center justify-center gap-2">
                                Provider Console
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </a>
                        @else
                            <a href="{{ route('admin.dashboard') }}" class="px-10 py-4 w-full sm:w-auto bg-slate-900 hover:bg-black text-white rounded-2xl font-bold shadow-xl shadow-slate-900/20 transition-all duration-300 text-lg">
                                Admin Suite
                            </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="px-10 py-4 w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold shadow-xl shadow-indigo-600/20 transition-all duration-300 text-lg group flex items-center justify-center gap-2">
                            Join AnySolution
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                        <a href="#services" class="px-10 py-4 w-full sm:w-auto bg-white hover:bg-slate-50 text-slate-900 border border-slate-200 rounded-2xl font-bold shadow-sm transition-all duration-300 text-lg">
                            Browse Services
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce hidden md:block">
            <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7-7-7"></path></svg>
        </div>
    </section>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
