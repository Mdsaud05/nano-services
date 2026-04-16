<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AnySolution') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Tailwind (CDN; avoids Vite build requirement) -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            tiffinSaffron: '#FF9933',
                            curryYellow: '#FFC300',
                            electricBlue: '#00E5FF',
                            darkBlack: '#0D0D0D',
                        }
                    }
                }
            }
        </script>

        <!-- Animations -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
        <!-- Smooth scroll (Lenis) -->
        <script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.10/dist/cdn.min.js"></script>

        <!-- App CSS (static file, required by prompt) -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>

    <body class="font-sans antialiased bg-darkBlack text-white">
        <x-navbar />

        <!-- Page Content -->
        <main class="relative">
            @isset($header)
                {{ $header }}
            @endisset

            @if (session('status'))
                <div class="fixed z-[80] top-[86px] left-1/2 -translate-x-1/2 w-[92vw] max-w-2xl px-4">
                    <div class="rounded-2xl border border-white/20 bg-white/5 backdrop-blur px-4 py-3 text-center text-sm sm:text-base">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>

        <x-footer />

        <!-- App JS (static file, required by prompt) -->
        <script src="{{ asset('js/app.js') }}" defer></script>
    </body>
</html>
