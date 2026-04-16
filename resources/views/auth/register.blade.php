<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - AnySolution</title>
    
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
                        slate: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 950: '#020617' }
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
                @apply bg-white/70 backdrop-blur-2xl border border-white shadow-xl shadow-slate-200/40;
            }
            .input-field {
                @apply w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/20 transition-all outline-none placeholder:text-slate-400;
            }
            .btn-primary {
                @apply w-full bg-indigo-600 hover:bg-indigo-700 text-white py-4 rounded-xl font-bold shadow-lg shadow-indigo-600/10 transition-all active:scale-[0.98];
            }
            .role-card {
                @apply flex-1 p-4 rounded-xl border-2 transition-all cursor-pointer flex flex-col items-center gap-2;
            }
        }
    </style>

    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen py-10 px-4 flex items-center justify-center">
    <div class="fixed top-0 left-0 w-full h-full -z-10 pointer-events-none" style="background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.04), transparent 50%);"></div>

    <div class="w-full max-w-2xl relative z-10 animate-fade-in" x-data="{ role: 'customer' }">
        <div class="text-center mb-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-4 group">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-cyan-600 text-lg font-extrabold text-white shadow-xl shadow-indigo-600/10 group-hover:scale-110 transition-transform">A</span>
                <span class="text-2xl font-extrabold tracking-tight text-slate-900">AnySolution</span>
            </a>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Create your account</h1>
            <p class="text-slate-500 mt-2">Join AnySolution to book professionals or offer your services.</p>
        </div>

        <div class="glass-panel p-8 md:p-10 rounded-[2.5rem]">
            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-8">
                @csrf

                <!-- Role Selection -->
                <div class="space-y-4">
                    <label class="block text-sm font-bold text-slate-500 text-center uppercase tracking-widest">I want to register as a:</label>
                    <div class="flex gap-4">
                        <div class="role-card" :class="role === 'customer' ? 'border-indigo-500 bg-indigo-50/50 text-indigo-600' : 'border-slate-100 bg-white text-slate-400'" @click="role = 'customer'">
                            <i class="fas fa-user text-xl"></i>
                            <span class="font-extrabold">Customer</span>
                            <input type="radio" name="role" value="customer" x-model="role" class="hidden">
                        </div>
                        <div class="role-card" :class="role === 'provider' ? 'border-emerald-500 bg-emerald-50/50 text-emerald-600' : 'border-slate-100 bg-white text-slate-400'" @click="role = 'provider'">
                            <i class="fas fa-briefcase text-xl"></i>
                            <span class="font-extrabold">Provider</span>
                            <input type="radio" name="role" value="provider" x-model="role" class="hidden">
                        </div>
                    </div>
                </div>

                <!-- Basic Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-extrabold text-slate-700 ml-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input-field" placeholder="John Doe">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-extrabold text-slate-700 ml-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="input-field" placeholder="john@example.com">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-extrabold text-slate-700 ml-1">Password</label>
                        <input type="password" name="password" required class="input-field" placeholder="••••••••">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-extrabold text-slate-700 ml-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="input-field" placeholder="••••••••">
                    </div>
                </div>

                <!-- Provider Specific Fields (Dynamically Shown) -->
                <template x-if="role === 'provider'">
                    <div class="space-y-8 pt-8 border-t border-slate-100 animate-fade-in">
                        <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-100 mb-6">
                            <p class="text-xs text-emerald-600 font-bold uppercase tracking-widest flex items-center gap-2">
                                <i class="fas fa-info-circle"></i> Provider Details Required
                            </p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-extrabold text-slate-700 ml-1">Professional Title</label>
                                <input type="text" name="professional_title" value="{{ old('professional_title') }}" class="input-field" placeholder="e.g. Master Electrician">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-extrabold text-slate-700 ml-1">Experience Years</label>
                                <input type="number" name="experience_years" value="{{ old('experience_years') }}" class="input-field" placeholder="e.g. 5">
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <label class="block text-sm font-extrabold text-slate-700 ml-1">Short Bio</label>
                            <textarea name="bio" class="input-field h-24" placeholder="Tell customers about your expertise...">{{ old('bio') }}</textarea>
                        </div>
                    </div>
                </template>

                <div class="pt-4">
                    <button type="submit" class="btn-primary" :class="role === 'provider' ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/10' : ''">
                        <span x-text="role === 'customer' ? 'Create Account' : 'Register as Provider'"></span>
                    </button>
                    
                    <p class="text-center text-sm text-slate-400 font-medium mt-6">
                        By signing up, you agree to our 
                        <a href="#" class="text-slate-600 hover:underline">Terms of Service</a>.
                    </p>
                </div>
            </form>

            <div class="mt-8 pt-8 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-500 font-medium">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700 font-extrabold ml-1 transition-colors">Log in here</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>