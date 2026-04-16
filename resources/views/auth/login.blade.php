<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - AnySolution</title>
    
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
                        slate: { 50: '#f8fafc', 100: '#f1f5f9', 950: '#020617' }
                    },
                    fontFamily: { inter: ['Inter', 'sans-serif'], outfit: ['Outfit', 'sans-serif'] },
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
                @apply bg-white/70 backdrop-blur-2xl border border-white/20 shadow-xl shadow-slate-200/50;
            }
            .hero-gradient {
                background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05), transparent 50%),
                            radial-gradient(circle at bottom left, rgba(6, 182, 212, 0.05), transparent 50%);
            }
            .input-field {
                @apply w-full bg-white border border-slate-200 rounded-xl px-4 py-3.5 text-slate-900 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/20 transition-all outline-none placeholder:text-slate-400;
            }
            .btn-primary {
                @apply w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-indigo-600/10 transition-all active:scale-[0.98];
            }
        }
    </style>
</head>
<body class="hero-gradient min-h-screen flex items-center justify-center p-4">
    <!-- Background Blobs -->
    <div class="fixed top-1/4 -left-20 w-80 h-80 bg-indigo-600/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed bottom-1/4 -right-20 w-80 h-80 bg-cyan-600/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10 animate-fade-in">
        <div class="text-center mb-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-6 group">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-cyan-600 text-xl font-extrabold text-white shadow-xl shadow-indigo-600/10 group-hover:scale-110 transition-transform">A</span>
                <span class="text-3xl font-extrabold tracking-tight text-slate-900">AnySolution</span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900">Welcome Back</h1>
            <p class="text-slate-500 mt-2">Log in to manage your professional services</p>
        </div>

        <div class="glass-panel p-8 md:p-10 rounded-[2.5rem]">
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-bold text-slate-700 ml-1">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input-field" placeholder="name@company.com">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1 font-bold ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between ml-1">
                        <label for="password" class="block text-sm font-bold text-slate-700">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-indigo-600 hover:text-indigo-700 font-bold">Forgot?</a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="input-field" placeholder="••••••••">
                    @error('password')
                        <p class="text-xs text-rose-600 mt-1 font-bold ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center gap-2 ml-1">
                    <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 bg-white text-indigo-600 focus:ring-indigo-500/20">
                    <label for="remember_me" class="text-sm font-bold text-slate-500">{{ __('Remember me') }}</label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary">
                        Sign In
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-8 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-500 font-medium">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-700 font-extrabold ml-1 transition-colors">Create account</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
