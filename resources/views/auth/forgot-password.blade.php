<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Forgot Password - AnySolution</title>
    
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
            .input-field {
                @apply w-full bg-white border border-slate-200 rounded-xl px-4 py-3.5 text-slate-900 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/20 transition-all outline-none placeholder:text-slate-400;
            }
            .btn-primary {
                @apply w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-indigo-600/10 transition-all active:scale-[0.98];
            }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="fixed top-1/4 left-1/4 w-80 h-80 bg-indigo-600/5 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="w-full max-w-md relative z-10 animate-fade-in">
        <div class="text-center mb-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-6 group">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-600 to-cyan-600 text-xl font-extrabold text-white shadow-xl shadow-indigo-600/10 group-hover:scale-110 transition-transform">A</span>
                <span class="text-3xl font-extrabold tracking-tight text-slate-900">AnySolution</span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900">Reset Password</h1>
            <p class="text-slate-500 mt-2 px-6">Forgot your password? No problem. Just let us know your email and we will email you a reset link.</p>
        </div>

        <div class="glass-panel p-8 md:p-10 rounded-[2.5rem]">
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div class="space-y-2">
                    <label for="email" class="block text-sm font-bold text-slate-700 ml-1">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input-field" placeholder="name@company.com">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1 font-bold ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-primary">
                        Email Reset Link
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-8 border-t border-slate-100 text-center">
                <a href="{{ route('login') }}" class="text-sm text-slate-500 hover:text-indigo-600 font-bold transition-colors inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left text-xs"></i> Back to login
                </a>
            </div>
        </div>
    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>
