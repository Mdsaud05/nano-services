@extends('layouts.site')

@section('title', $category->name . ' Services')

@section('content')
<div class="py-24 bg-slate-950">
    <div class="container mx-auto px-4">
        <!-- Breadcrumbs / Header -->
        <div class="mb-12">
            <nav class="flex text-sm text-slate-500 mb-4">
                <a href="{{ route('home') }}" class="hover:text-indigo-400">Home</a>
                <span class="mx-2">/</span>
                <span class="text-slate-300">Categories</span>
                <span class="mx-2">/</span>
                <span class="text-indigo-400 font-medium">{{ $category->name }}</span>
            </nav>
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-4">
                {{ $category->name }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">Experts</span>
            </h1>
            <p class="text-slate-400 max-w-2xl text-lg">
                Find the best professionals for {{ strtolower($category->name) }} in your area. All providers are verified and rated by the community.
            </p>
        </div>

        @if($category->providers && $category->providers->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($category->providers as $provider)
                    <div class="glass-panel p-6 rounded-2xl group hover:border-indigo-500/30 transition-all border border-slate-900">
                        <div class="flex items-start gap-4 mb-6">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-800 shrink-0 border border-slate-700">
                                @if($provider->profile_photo)
                                    <img src="{{ Storage::url($provider->profile_photo) }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-600"><i class="fas fa-user-tie text-2xl"></i></div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-xl text-white group-hover:text-indigo-400 transition-colors">{{ $provider->name }}</h3>
                                <div class="flex items-center gap-2 mt-1">
                                    <div class="flex text-amber-500 text-xs">
                                        @php $rating = $provider->reviews_avg_rating ?? 5.0 @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $rating ? '' : 'text-slate-700' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="text-xs text-slate-500">({{ $provider->reviews_count ?? 0 }} reviews)</span>
                                </div>
                            </div>
                        </div>

                        <p class="text-sm text-slate-400 mb-6 line-clamp-2">
                            {{ $provider->providerProfile->bio ?? 'No bio available for this provider.' }}
                        </p>

                        <div class="grid grid-cols-2 gap-4 text-xs mb-6 px-4 py-3 bg-slate-900/50 rounded-xl border border-slate-800">
                            <div class="text-slate-500">
                                <div class="font-bold text-slate-300">Experience</div>
                                <div>{{ $provider->providerProfile->experience_years ?? 0 }} Years</div>
                            </div>
                            <div class="text-slate-500">
                                <div class="font-bold text-slate-300">Location</div>
                                <div>{{ $provider->providerProfile->city ?? 'Nearby' }}</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <span class="text-xs text-slate-500 block uppercase font-bold tracking-wider">Starts at</span>
                                <span class="text-xl font-bold text-emerald-400">₹{{ number_format($provider->providerProfile->starting_price ?? 500) }}</span>
                            </div>
                            <a href="{{ route('provider.profile', $provider->id) }}" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold rounded-xl transition-all shadow-lg shadow-indigo-600/10">
                                View Profile
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="glass-panel p-16 rounded-3xl text-center">
                <div class="w-20 h-20 bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-700 text-3xl">
                    <i class="fas fa-user-slash"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-2">No Providers Found</h3>
                <p class="text-slate-500 max-w-sm mx-auto mb-8">We currently don't have any verified professionals in the {{ $category->name }} category. Check back soon!</p>
                <a href="{{ route('home') }}" class="text-indigo-400 font-bold hover:underline">Go Back Home</a>
            </div>
        @endif
    </div>
</div>
@endsection
