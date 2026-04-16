@extends('layouts.site')

@section('title', 'About Us')

@section('content')
<div class="py-24 bg-slate-950">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-16">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">Story</span></h1>
            <p class="text-xl text-slate-400 leading-relaxed">
                Nano-Services was born out of a simple idea: that finding reliable help for your home and business should be as easy as ordering a meal online.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-12 items-center mb-24">
            <div>
                <h2 class="text-3xl font-bold mb-6 text-white text-gradient">Our Mission</h2>
                <p class="text-slate-400 mb-6 leading-relaxed">
                    We aim to empower local service professionals by providing them with the tools and platform to reach more customers, while offering consumers a safe, reliable, and transparent way to get things done.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 text-slate-300">
                        <i class="fas fa-check-circle text-indigo-400"></i>
                        Verification & Trust at the core
                    </li>
                    <li class="flex items-center gap-3 text-slate-300">
                        <i class="fas fa-check-circle text-indigo-400"></i>
                        Seamless Digital Experience
                    </li>
                    <li class="flex items-center gap-3 text-slate-300">
                        <i class="fas fa-check-circle text-indigo-400"></i>
                        Quality Guaranteed
                    </li>
                </ul>
            </div>
            <div class="glass-panel p-2 rounded-3xl">
                <div class="bg-slate-900 rounded-2xl p-12 text-center aspect-video flex items-center justify-center">
                    <i class="fas fa-rocket text-7xl text-indigo-500/20"></i>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl font-bold text-white mb-2">2024</div>
                <div class="text-sm text-slate-500 uppercase tracking-widest">Founded</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-white mb-2">10k+</div>
                <div class="text-sm text-slate-500 uppercase tracking-widest">Users</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-white mb-2">500+</div>
                <div class="text-sm text-slate-500 uppercase tracking-widest">Providers</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-white mb-2">15+</div>
                <div class="text-sm text-slate-500 uppercase tracking-widest">Cities</div>
            </div>
        </div>
    </div>
</div>
@endsection
