<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'AnySolution'))</title>
    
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
            body { @apply bg-slate-50 text-slate-900 antialiased selection:bg-indigo-100 selection:text-indigo-600 font-inter; }
            h1, h2, h3, h4, h5, h6 { @apply font-outfit; }
        }
        @layer components {
            .glass-panel {
                @apply bg-white/70 backdrop-blur-xl border border-white shadow-xl shadow-slate-200/40;
            }
            .hero-gradient {
                background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.04), transparent 40%),
                            radial-gradient(circle at bottom left, rgba(6, 182, 212, 0.04), transparent 40%);
            }
            .blob {
                border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
                @apply bg-indigo-400/10;
                animation: morph 8s ease-in-out infinite both alternate;
            }
            @keyframes morph {
                0%, 100% { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
                34% { border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%; }
                67% { border-radius: 100% 60% 60% 100% / 100% 100% 60% 60%; }
            }
            .btn-primary {
                @apply bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-indigo-600/10 transition-all duration-300 active:scale-95;
            }
        }
    </style>

    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <div class="relative min-h-screen flex flex-col overflow-x-hidden hero-gradient">
        <!-- Background Decorations -->
        <div class="fixed top-1/4 left-1/4 w-96 h-96 bg-indigo-400/5 rounded-full blur-3xl blob mix-blend-multiply pointer-events-none"></div>
        <div class="fixed bottom-1/4 right-1/4 w-96 h-96 bg-cyan-400/5 rounded-full blur-3xl blob mix-blend-multiply pointer-events-none" style="animation-delay: 2s; animation-direction: reverse;"></div>

        <x-site.navbar />

        <main class="flex-1 relative z-10 p-4 md:p-8">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>

        <x-site.footer />
    </div>

    @stack('scripts')
</body>
</html>
