@extends('layouts.site')

@section('title', 'How It Works')

@section('content')
<div class="py-24 bg-slate-950">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-24">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">Simple Steps to <br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-cyan-400 to-emerald-400">Get Things Done</span></h1>
            <p class="text-xl text-slate-400">Experience a seamless way to connect with professionals and manage your tasks.</p>
        </div>

        <div class="max-w-5xl mx-auto space-y-32">
            <!-- Step 1 -->
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="flex-1 order-2 md:order-1 text-center md:text-left">
                    <div class="inline-block px-4 py-1.5 bg-indigo-500/10 rounded-full text-indigo-400 font-bold text-sm mb-6 uppercase tracking-widest">Step 01</div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Post Your Service Request</h2>
                    <p class="text-lg text-slate-400 leading-relaxed mb-8">
                        Tell us exactly what you need. Provide details about the task, your preferred schedule, and your budget range. The more details you provide, the better quotes you'll receive.
                    </p>
                    <div class="flex items-center gap-4 justify-center md:justify-start">
                        <div class="flex -space-x-2">
                            <div class="w-10 h-10 rounded-full bg-slate-800 border-2 border-slate-950 flex items-center justify-center"><i class="fas fa-user text-xs"></i></div>
                            <div class="w-10 h-10 rounded-full bg-indigo-600 border-2 border-slate-950 flex items-center justify-center"><i class="fas fa-file-alt text-xs"></i></div>
                        </div>
                        <span class="text-sm text-slate-500">Join 10,000+ users today</span>
                    </div>
                </div>
                <div class="flex-1 order-1 md:order-2">
                    <div class="glass-panel p-8 rounded-[40px] border-slate-800 shadow-2xl relative overflow-hidden group">
                        <div class="bg-indigo-600/20 absolute inset-0 blur-3xl rounded-full scale-50 group-hover:scale-100 transition-transform duration-1000"></div>
                        <div class="relative bg-slate-900 rounded-3xl p-12 text-center border border-slate-800">
                             <i class="fas fa-paper-plane text-6xl text-indigo-400 mb-6 block"></i>
                             <div class="font-bold text-slate-500">Instant Broadcast</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="flex-1">
                    <div class="glass-panel p-8 rounded-[40px] border-slate-800 shadow-2xl relative overflow-hidden group">
                        <div class="bg-cyan-600/20 absolute inset-0 blur-3xl rounded-full scale-50 group-hover:scale-100 transition-transform duration-1000"></div>
                        <div class="relative bg-slate-900 rounded-3xl p-12 text-center border border-slate-800">
                             <i class="fas fa-comments-dollar text-6xl text-cyan-400 mb-6 block"></i>
                             <div class="font-bold text-slate-500">Live Bidding</div>
                        </div>
                    </div>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <div class="inline-block px-4 py-1.5 bg-cyan-500/10 rounded-full text-cyan-400 font-bold text-sm mb-6 uppercase tracking-widest">Step 02</div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Receive & Compare Proposals</h2>
                    <p class="text-lg text-slate-400 leading-relaxed mb-8">
                        Sit back as verified professionals send you their competitive proposals. Compare them based on price, their past reviews, portfolio, and experience levels.
                    </p>
                    <ul class="space-y-4 inline-block text-left">
                        <li class="flex items-center gap-3 text-slate-300">
                            <i class="fas fa-check text-cyan-400 text-xs"></i>
                            Verified Provider Reviews
                        </li>
                        <li class="flex items-center gap-3 text-slate-300">
                            <i class="fas fa-check text-cyan-400 text-xs"></i>
                            Full Price Transparency
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="flex-1 order-2 md:order-1 text-center md:text-left">
                    <div class="inline-block px-4 py-1.5 bg-emerald-500/10 rounded-full text-emerald-400 font-bold text-sm mb-6 uppercase tracking-widest">Step 03</div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Choose, Book & Relax</h2>
                    <p class="text-lg text-slate-400 leading-relaxed mb-8">
                        Select the professional that fits your needs and book them instantly. Track the progress in real-time, communicate via our platform, and pay securely once the job is done.
                    </p>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-2xl font-bold transition-all shadow-xl shadow-emerald-600/20">
                        Start Now <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                </div>
                <div class="flex-1 order-1 md:order-2">
                    <div class="glass-panel p-8 rounded-[40px] border-slate-800 shadow-2xl relative overflow-hidden group">
                        <div class="bg-emerald-600/20 absolute inset-0 blur-3xl rounded-full scale-50 group-hover:scale-100 transition-transform duration-1000"></div>
                        <div class="relative bg-slate-900 rounded-3xl p-12 text-center border border-slate-800">
                             <i class="fas fa-star-half-alt text-6xl text-emerald-400 mb-6 block"></i>
                             <div class="font-bold text-slate-500">Quality Assured</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
