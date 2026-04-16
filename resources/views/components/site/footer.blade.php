<footer id="footer" class="border-t border-slate-800 bg-slate-950 text-slate-400">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-5">
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 group">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-cyan-600 text-sm font-extrabold text-white shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition-transform">A</span>
                    <span class="text-xl font-extrabold text-white tracking-tight">AnySolution</span>
                </a>
                <p class="mt-6 max-w-sm text-base leading-relaxed text-slate-400">
                    Your premier destination for verified professional services. We connect top-tier talent with customers who value quality and reliability.
                </p>
                <div class="mt-8 flex gap-4">
                    <a href="#" class="flex h-11 w-11 items-center justify-center rounded-xl border border-slate-800 bg-slate-900 text-slate-400 transition hover:border-indigo-500/50 hover:text-indigo-400 hover:bg-indigo-500/5" aria-label="Twitter">
                        <i class="fab fa-twitter text-lg"></i>
                    </a>
                    <a href="#" class="flex h-11 w-11 items-center justify-center rounded-xl border border-slate-800 bg-slate-900 text-slate-400 transition hover:border-indigo-500/50 hover:text-indigo-400 hover:bg-indigo-500/5" aria-label="Facebook">
                        <i class="fab fa-facebook-f text-lg"></i>
                    </a>
                    <a href="#" class="flex h-11 w-11 items-center justify-center rounded-xl border border-slate-800 bg-slate-900 text-slate-400 transition hover:border-indigo-500/50 hover:text-indigo-400 hover:bg-indigo-500/5" aria-label="Instagram">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                    <a href="#" class="flex h-11 w-11 items-center justify-center rounded-xl border border-slate-800 bg-slate-900 text-slate-400 transition hover:border-indigo-500/50 hover:text-indigo-400 hover:bg-indigo-500/5" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in text-lg"></i>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-widest text-white">Quick Links</h3>
                <ul class="mt-6 space-y-4 text-sm">
                    <li><a href="{{ route('about') }}" class="transition hover:text-indigo-400">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="transition hover:text-indigo-400">Contact</a></li>
                    <li><a href="{{ route('faqs') }}" class="transition hover:text-indigo-400">FAQs</a></li>
                    <li><a href="{{ route('privacy') }}" class="transition hover:text-indigo-400">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="transition hover:text-indigo-400">Terms of Service</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-widest text-white">Categories</h3>
                <ul class="mt-6 space-y-4 text-sm">
                    @foreach(\App\Models\ServiceCategory::where('is_active', true)->take(5)->get() as $cat)
                        <li><a href="{{ route('category.show', $cat->slug) }}" class="transition hover:text-indigo-400">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-widest text-white">Newsletter</h3>
                <p class="mt-6 text-sm text-slate-400">Subscribe for updates and special offers.</p>
                <form action="{{ route('newsletter.store') }}" method="POST" class="mt-4 flex flex-col gap-3">
                    @csrf
                    <input type="email" name="email" placeholder="Your email" class="w-full rounded-xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all">
                    <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white transition hover:bg-indigo-500 shadow-lg shadow-indigo-500/20">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="mt-16 border-t border-slate-900 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-sm text-slate-500">
                &copy; {{ date('Y') }} AnySolution. All rights reserved.
            </p>
            <div class="flex items-center gap-6 text-sm text-slate-500">
                <span class="flex items-center gap-2"><i class="fas fa-envelope text-indigo-400/60"></i> help@anysolution.com</span>
                <span class="flex items-center gap-2"><i class="fas fa-phone text-indigo-400/60"></i> +1 234 567 890</span>
            </div>
        </div>
    </div>
</footer>
