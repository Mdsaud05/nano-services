<x-app-layout>
    <div class="relative min-h-screen pt-28 pb-16">
        <div class="mx-auto max-w-2xl px-4">
            <div class="rounded-3xl border border-white/10 bg-white/5 backdrop-blur p-6 sm:p-8">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-semibold">
                            {{ $type === 'tiffin' ? 'Order AnySolution Tiffin' : 'Book AnySolution Electrical' }}
                        </h1>
                        <p class="mt-2 text-white/70 text-sm">
                            Share your details. We will confirm your request shortly.
                        </p>
                    </div>
                    <div class="hidden sm:block">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl border border-white/10 bg-white/5">
                            {{ $type === 'tiffin' ? '🍱' : '⚡' }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('book.store', ['type' => $type]) }}" class="mt-8">
                    @csrf

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="name" :value="__('Full Name')" />
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                   class="mt-1 block w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#FFC300]/40"/>
                            @error('name') <div class="mt-2 text-sm text-red-300">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <x-input-label for="phone" :value="__('Phone')" />
                            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required
                                   class="mt-1 block w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#FFC300]/40"/>
                            @error('phone') <div class="mt-2 text-sm text-red-300">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4">
                        <x-input-label for="email" :value="__('Email (optional)')" />
                        <input id="email" name="email" type="email" value="{{ old('email') }}"
                               class="mt-1 block w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#FFC300]/40"/>
                        @error('email') <div class="mt-2 text-sm text-red-300">{{ $message }}</div> @enderror
                    </div>

                    <div class="mt-4 grid sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="service_date" :value="__('Service Date')" />
                            <input id="service_date" name="service_date" type="date"
                                   value="{{ old('service_date', now()->toDateString()) }}" required
                                   class="mt-1 block w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-[#FFC300]/40"/>
                            @error('service_date') <div class="mt-2 text-sm text-red-300">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Notes (optional)')" />
                            <input id="notes" name="notes" type="text" value="{{ old('notes') }}"
                                   placeholder="Any preferences or issue details"
                                   class="mt-1 block w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-[#FFC300]/40"/>
                            @error('notes') <div class="mt-2 text-sm text-red-300">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <button type="submit"
                                class="flex-1 rounded-2xl border border-white/10 bg-white/10 py-4 text-center font-semibold hover:bg-white/15 transition">
                            Submit Request
                        </button>
                        <a href="{{ route('home') }}"
                           class="rounded-2xl border border-white/10 bg-white/5 py-4 px-4 text-sm font-semibold text-center hover:bg-white/10 transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

