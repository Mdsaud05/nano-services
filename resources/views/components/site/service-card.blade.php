@props([
    'title',
    'description',
    'image',
    'alt' => '',
    'href' => '#services',
])

<article
    {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-md shadow-slate-900/5 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-500/10']) }}
>
    <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
        <img
            src="{{ $image }}"
            alt="{{ $alt ?: $title }}"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
            loading="lazy"
            width="800"
            height="600"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 to-transparent opacity-0 transition group-hover:opacity-100"></div>
    </div>
    <div class="flex flex-1 flex-col p-6 sm:p-7">
        <h3 class="text-xl font-bold tracking-tight text-slate-900">{{ $title }}</h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600">{{ $description }}</p>
        <a
            href="{{ $href }}"
            class="mt-6 inline-flex w-fit items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition group-hover:bg-gradient-to-r group-hover:from-orange-500 group-hover:to-amber-500"
        >
            Explore
            <svg class="h-4 w-4 transition group-hover:translate-x-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</article>
