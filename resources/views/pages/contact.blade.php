@extends('layouts.site')

@section('title', 'Contact Us')

@section('content')
<div class="py-24 bg-slate-950">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-16">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">Get in <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-cyan-400">Touch</span></h1>
            <p class="text-xl text-slate-400">Have questions? We're here to help you 24/7.</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-12 max-w-6xl mx-auto">
            <div class="lg:col-span-1 space-y-8">
                <div class="glass-panel p-8 rounded-2xl border border-slate-900">
                    <div class="w-12 h-12 bg-indigo-500/10 rounded-xl flex items-center justify-center text-xl text-indigo-400 mb-6">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Email Us</h3>
                    <p class="text-slate-400 text-sm mb-4">Our support team usually responds within 2 hours.</p>
                    <a href="mailto:support@nano-services.com" class="text-indigo-400 font-bold hover:underline">support@nano-services.com</a>
                </div>

                <div class="glass-panel p-8 rounded-2xl border border-slate-900">
                    <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center text-xl text-cyan-400 mb-6">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Call Us</h3>
                    <p class="text-slate-400 text-sm mb-4">Available Mon-Sat, 9AM to 6PM IST.</p>
                    <a href="tel:+911800123456" class="text-cyan-400 font-bold hover:underline">+91 1800 123 456</a>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="glass-panel p-8 rounded-3xl border border-slate-900">
                    <form action="#" class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-slate-400 mb-2 uppercase tracking-widest">Full Name</label>
                                <input type="text" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all" placeholder="John Doe">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-400 mb-2 uppercase tracking-widest">Email Address</label>
                                <input type="email" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all" placeholder="john@example.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-400 mb-2 uppercase tracking-widest">Subject</label>
                            <input type="text" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all" placeholder="How can we help?">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-400 mb-2 uppercase tracking-widest">Message</label>
                            <textarea rows="5" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-white focus:ring-2 focus:ring-indigo-500 outline-none transition-all" placeholder="Tell us more about your inquiry..."></textarea>
                        </div>
                        <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold shadow-lg shadow-indigo-600/20 transition-all text-lg">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
