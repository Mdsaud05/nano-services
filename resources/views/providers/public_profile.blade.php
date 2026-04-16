@extends('layouts.site')

@section('title', $provider->name . ' - Professional Profile')

@section('content')
<div class="py-24 bg-slate-950">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-3 gap-12 max-w-7xl mx-auto">
            
            <!-- Left Column: Profile Info -->
            <div class="lg:col-span-1 space-y-8">
                <div class="glass-panel p-8 rounded-3xl text-center sticky top-28">
                    <div class="w-32 h-32 rounded-[32px] overflow-hidden bg-slate-800 mx-auto mb-6 border-4 border-slate-900 shadow-2xl">
                        @if($provider->profile_photo)
                            <img src="{{ Storage::url($provider->profile_photo) }}" alt="" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-600 text-5xl"><i class="fas fa-user-tie"></i></div>
                        @endif
                    </div>
                    
                    <h1 class="text-3xl font-extrabold text-white mb-2">{{ $provider->name }}</h1>
                    <p class="text-indigo-400 font-medium mb-4">{{ $provider->providerProfile->professional_title ?? 'Service Provider' }}</p>
                    
                    <div class="flex justify-center items-center gap-2 mb-8">
                        <div class="flex text-amber-500">
                            @php $rating = $provider->reviews_avg_rating ?? 5.0 @endphp
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $rating ? '' : 'text-slate-800' }}"></i>
                            @endfor
                        </div>
                        <span class="text-sm text-slate-500">({{ $provider->reviews_count ?? 0 }} Reviews)</span>
                    </div>

                    <div class="space-y-4 border-t border-slate-800 pt-8 text-left">
                        <div class="flex items-center gap-4">
                            <i class="fas fa-briefcase text-slate-500 w-5"></i>
                            <div>
                                <div class="text-xs text-slate-500 uppercase font-bold tracking-widest">Experience</div>
                                <div class="text-slate-200 font-medium">{{ $provider->providerProfile->experience_years ?? 0 }} Years</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <i class="fas fa-map-marker-alt text-slate-500 w-5"></i>
                            <div>
                                <div class="text-xs text-slate-500 uppercase font-bold tracking-widest">Location</div>
                                <div class="text-slate-200 font-medium">{{ $provider->providerProfile->city ?? 'Nearby' }}, {{ $provider->providerProfile->state ?? 'IN' }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <i class="fas fa-check-circle text-emerald-500 w-5"></i>
                            <div>
                                <div class="text-xs text-slate-500 uppercase font-bold tracking-widest">Verification</div>
                                <div class="text-emerald-400 font-bold">Verified Professional</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('register') }}" class="block w-full py-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-2xl font-bold shadow-lg shadow-indigo-600/20 transition-all text-lg">
                            Book This Provider
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column: Details & Reviews -->
            <div class="lg:col-span-2 space-y-12">
                <!-- About -->
                <section>
                    <h2 class="text-3xl font-extrabold text-white mb-6">About <span class="text-indigo-400">me</span></h2>
                    <div class="glass-panel p-8 rounded-3xl border border-slate-900 leading-relaxed text-slate-400">
                        {{ $provider->providerProfile->bio ?? 'The provider has not shared a bio yet.' }}
                    </div>
                </section>

                <!-- Stats/Highlights -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    <div class="glass-panel p-6 rounded-2xl border border-slate-900 text-center">
                        <div class="text-2xl font-bold text-white mb-1">₹{{ number_format($provider->providerProfile->starting_price ?? 500) }}</div>
                        <div class="text-xs text-slate-500 uppercase font-bold">Starting Price</div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl border border-slate-900 text-center">
                        <div class="text-2xl font-bold text-white mb-1">50+</div>
                        <div class="text-xs text-slate-500 uppercase font-bold">Jobs Done</div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl border border-slate-900 text-center">
                        <div class="text-2xl font-bold text-white mb-1">100%</div>
                        <div class="text-xs text-slate-500 uppercase font-bold">Reliability</div>
                    </div>
                </div>

                <!-- Reviews -->
                <section>
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-3xl font-extrabold text-white">Guest <span class="text-cyan-400">Reviews</span></h2>
                        <div class="text-sm text-slate-500">Average Rating: <span class="text-amber-500 font-bold">{{ number_format($rating, 1) }}</span></div>
                    </div>

                    @if($provider->reviews && $provider->reviews->count() > 0)
                        <div class="space-y-6">
                            @foreach($provider->reviews as $review)
                                <div class="glass-panel p-6 rounded-2xl border border-slate-900">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-500">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-200">{{ $review->is_anonymous ? 'Anonymous Customer' : ($review->reviewer->name ?? 'Customer') }}</div>
                                                <div class="text-xs text-slate-500">{{ $review->created_at->format('M d, Y') }}</div>
                                            </div>
                                        </div>
                                        <div class="flex text-amber-500 text-xs">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-slate-800' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    <p class="text-slate-400 italic leading-relaxed">
                                        "{{ $review->comment }}"
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="glass-panel p-12 rounded-3xl text-center border border-dashed border-slate-800">
                            <i class="fas fa-comment-dots text-4xl text-slate-800 mb-4 block"></i>
                            <p class="text-slate-500">No reviews submitted for this provider yet.</p>
                        </div>
                    @endif
                </section>
            </div>

        </div>
    </div>
</div>
@endsection
