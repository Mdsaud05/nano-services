@extends('layouts.site')

@section('title', 'Frequently Asked Questions')

@section('content')
<div class="py-24 bg-slate-950">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-16">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">Common <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-rose-400">Questions</span></h1>
            <p class="text-xl text-slate-400">Find answers to the most frequently asked questions about Nano-Services.</p>
        </div>

        <div class="max-w-3xl mx-auto space-y-4" x-data="{ active: 1 }">
            <!-- FAQ 1 -->
            <div class="glass-panel rounded-2xl border border-slate-800 overflow-hidden transition-all" :class="active === 1 ? 'border-indigo-500/30' : ''">
                <button @click="active = active === 1 ? null : 1" class="w-full px-8 py-6 flex justify-between items-center text-left">
                    <span class="font-bold text-xl text-white">How do I book a service?</span>
                    <i class="fas fa-chevron-down text-slate-500 transition-transform" :class="active === 1 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="active === 1" x-collapse class="px-8 pb-6 text-slate-400 leading-relaxed">
                    Simply register as a customer, go to your dashboard, and post a service request. Our verified providers will see your request and send you their proposals with price quotes. You can then review their profiles and choose the best one.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="glass-panel rounded-2xl border border-slate-800 overflow-hidden transition-all" :class="active === 2 ? 'border-indigo-500/30' : ''">
                <button @click="active = active === 2 ? null : 2" class="w-full px-8 py-6 flex justify-between items-center text-left">
                    <span class="font-bold text-xl text-white">Are the providers verified?</span>
                    <i class="fas fa-chevron-down text-slate-500 transition-transform" :class="active === 2 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="active === 2" x-collapse class="px-8 pb-6 text-slate-400 leading-relaxed">
                    Yes, all providers on Nano-Services undergo a multi-step verification process, including background checks and skill assessments, to ensure you receive high-quality and safe service.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="glass-panel rounded-2xl border border-slate-800 overflow-hidden transition-all" :class="active === 3 ? 'border-indigo-500/30' : ''">
                <button @click="active = active === 3 ? null : 3" class="w-full px-8 py-6 flex justify-between items-center text-left">
                    <span class="font-bold text-xl text-white">How do payments work?</span>
                    <i class="fas fa-chevron-down text-slate-500 transition-transform" :class="active === 3 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="active === 3" x-collapse class="px-8 pb-6 text-slate-400 leading-relaxed">
                    Payments are handled securely through our platform. Once you accept a proposal, you can pay via several methods. The funds are held in escrow and only released to the provider after you confirm the service is completed satisfactorily.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="glass-panel rounded-2xl border border-slate-800 overflow-hidden transition-all" :class="active === 4 ? 'border-indigo-500/30' : ''">
                <button @click="active = active === 4 ? null : 4" class="w-full px-8 py-6 flex justify-between items-center text-left">
                    <span class="font-bold text-xl text-white">What if I'm not happy with the service?</span>
                    <i class="fas fa-chevron-down text-slate-500 transition-transform" :class="active === 4 ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="active === 4" x-collapse class="px-8 pb-6 text-slate-400 leading-relaxed">
                    Customer satisfaction is our priority. If you encounter any issues, you can raise a dispute through our support system. We will mediate between you and the provider to find a fair resolution.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
