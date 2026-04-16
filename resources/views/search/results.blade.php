@extends('layouts.site')

@section('title', 'Search Results for ' . ($query ?: 'Global Search'))

@section('content')
<div class="py-24 bg-slate-950">
    <div class="container mx-auto px-4">
        <!-- Results Header -->
        <div class="mb-12">
            <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-4">
                Results for <span class="text-indigo-400">"{{ $query ?: 'All Services' }}"</span>
                @if($location)
                    <span class="text-slate-500 text-2xl font-normal block mt-2">in {{ $location }}</span>
                @endif
            </h1>
            <p class="text-slate-500">{{ $providers->count() }} professionals found matching your search.</p>
        </div>

        <div class="grid lg:grid-cols-4 gap-12">
            <!-- Filters Sidebar (Desktop) -->
            <div class="hidden lg:block lg:col-span-1 border-r border-slate-800 pr-8">
                <div class="sticky top-28 space-y-8">
                    <div>
                        <h3 class="text-white font-bold mb-4 uppercase tracking-widest text-xs">Categories Found</h3>
                        <div class="space-y-2">
                            @foreach($categories as $category)
                                <a href="{{ route('category.show', $category->slug) }}" class="flex justify-between items-center text-slate-400 hover:text-indigo-400 py-1 transition">
                                    <span>{{ $category->name }}</span>
                                    <span class="text-xs bg-slate-900 px-2 py-0.5 rounded text-slate-600">{{ $category->providers_count ?? 0 }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h3 class="text-white font-bold mb-4 uppercase tracking-widest text-xs">Rating</h3>
                        <div class="space-y-3">
                            @for($i = 4; $i >= 1; $i--)
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="checkbox" class="w-5 h-5 bg-slate-900 border-slate-700 rounded text-indigo-500 focus:ring-0 focus:ring-offset-0">
                                    <span class="text-slate-400 group-hover:text-slate-200 flex items-center gap-1">
                                        {{ $i }}+ <i class="fas fa-star text-amber-500 text-xs"></i>
                                    </span>
                                </label>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results List -->
            <div class="lg:col-span-3 space-y-8">
                @if($providers->count() > 0)
                    @foreach($providers as $provider)
                        <div class="glass-panel p-8 rounded-3xl group hover:border-indigo-500/30 transition-all border border-slate-900 flex flex-col md:flex-row gap-8 items-center md:items-start text-center md:text-left">
                            <div class="w-32 h-32 rounded-[32px] overflow-hidden bg-slate-800 shrink-0 border-4 border-slate-900 shadow-xl self-center">
                                @if($provider->profile_photo)
                                    <img src="{{ Storage::url($provider->profile_photo) }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-600 text-4xl"><i class="fas fa-user-tie"></i></div>
                                @endif
                            </div>
                            
                            <div class="flex-1 space-y-4">
                                <div>
                                    <h2 class="text-2xl font-extrabold text-white mb-1 group-hover:text-indigo-400 transition-colors">{{ $provider->name }}</h2>
                                    <p class="text-indigo-400 font-medium">{{ $provider->providerProfile->professional_title ?? 'Service Provider' }}</p>
                                </div>
                                
                                <p class="text-slate-500 line-clamp-2 max-w-2xl italic">
                                    "{{ $provider->providerProfile->bio ?? 'Highly skilled professional ready to take on your tasks with speed and precision.' }}"
                                </p>

                                <div class="flex flex-wrap items-center gap-y-4 gap-x-8">
                                    <div class="flex items-center gap-2">
                                        <div class="flex text-amber-500 text-sm">
                                            @php $rating = $provider->reviews_avg_rating ?? 5.0 @endphp
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $rating ? '' : 'text-slate-800' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="text-sm font-bold text-slate-400">{{ number_format($rating, 1) }}</span>
                                        <span class="text-xs text-slate-600">({{ $provider->reviews_count ?? 0 }} reviews)</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-slate-500">
                                        <i class="fas fa-map-marker-alt text-xs"></i>
                                        <span class="text-sm">{{ $provider->providerProfile->city ?? 'Local' }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-slate-500">
                                        <i class="fas fa-calendar-check text-xs"></i>
                                        <span class="text-sm">{{ $provider->providerProfile->experience_years ?? 0 }} yrs exp</span>
                                    </div>
                                </div>
                            </div>

                            <div class="md:w-48 w-full border-t md:border-t-0 md:border-l border-slate-800 pt-6 md:pt-0 md:pl-8 flex md:flex-col justify-between md:justify-center items-center md:items-end gap-4">
                                <div class="text-right">
                                    <span class="text-xs text-slate-600 block uppercase font-bold tracking-widest mb-1">Starting at</span>
                                    <span class="text-2xl font-black text-emerald-400">₹{{ number_format($provider->providerProfile->starting_price ?? 500) }}</span>
                                </div>
                                <a href="{{ route('provider.profile', $provider->id) }}" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold rounded-2xl transition-all shadow-lg shadow-indigo-600/10">
                                    View Profile
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="glass-panel p-20 rounded-[40px] text-center">
                        <div class="w-24 h-24 bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-8 border border-slate-800 text-slate-700 text-4xl">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="text-3xl font-extrabold text-white mb-4">No professionals found</h3>
                        <p class="text-slate-500 text-lg mb-10 max-w-md mx-auto">We couldn't find any service providers matching your current search criteria. Try adjusting your keywords or location.</p>
                        <a href="{{ route('home') }}" class="px-10 py-4 bg-slate-900 hover:bg-slate-800 text-indigo-400 font-bold rounded-2xl border border-slate-800 transition-all">
                            Reset Search
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
