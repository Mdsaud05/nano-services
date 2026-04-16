@extends('layouts.site')

@section('title', 'Terms and Conditions')

@section('content')
<div class="py-24 bg-slate-950">
    <div class="container mx-auto px-4 max-w-4xl">
        <h1 class="text-4xl font-extrabold text-white mb-8">Terms and <span class="text-indigo-400">Conditions</span></h1>
        
        <div class="glass-panel p-8 md:p-12 rounded-3xl border border-slate-900 text-slate-400 space-y-8 leading-relaxed">
            <section>
                <h2 class="text-2xl font-bold text-white mb-4">1. Introduction</h2>
                <p>Welcome to Nano-Services. By using our platform, you agree to these terms. Please read them carefully.</p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-white mb-4">2. Using Our Services</h2>
                <p>You must follow any policies made available to you within the Services. Do not misuse our Services. For example, do not interfere with our Services or try to access them using a method other than the interface and the instructions that we provide.</p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-white mb-4">3. Your Nano-Services Account</h2>
                <p>You may need an Account in order to use some of our Services. You are responsible for the activity that happens on or through your Account. Try not to reuse your password on third-party applications.</p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-white mb-4">4. Privacy Protection</h2>
                <p>Our privacy policies explain how we treat your personal data and protect your privacy when you use our Services. By using our Services, you agree that Nano-Services can use such data in accordance with our privacy policies.</p>
            </section>

            <section>
                <h2 class="text-2xl font-bold text-white mb-4">5. Payments and Disputes</h2>
                <p>Payments for services are handled through our secure platform. In case of disputes between customers and providers, Nano-Services provides a mediation process to resolve issues fairly.</p>
            </section>

            <p class="pt-8 text-sm italic">Last updated: April 15, 2026</p>
        </div>
    </div>
</div>
@endsection
