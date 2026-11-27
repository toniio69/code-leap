<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Error') - {{ config('app.name') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0) rotate(-4deg); }
                50% { transform: translateY(-18px) rotate(4deg); }
            }
            @keyframes sway {
                0%, 100% { transform: rotate(-6deg); }
                50% { transform: rotate(6deg); }
            }
            @keyframes twinkle {
                0%, 100% { opacity: .2; transform: scale(.8); }
                50% { opacity: 1; transform: scale(1.2); }
            }
            @keyframes drift {
                0% { transform: translateY(0); }
                100% { transform: translateY(-120vh); }
            }
            .astro-float { animation: float 6s ease-in-out infinite; transform-origin: center; }
            .astro-strap { animation: sway 3.5s ease-in-out infinite; transform-origin: 20px 20px; }
            .astro-star { animation: twinkle 3s ease-in-out infinite; }
            .astro-star:nth-child(2) { animation-delay: .5s; }
            .astro-star:nth-child(3) { animation-delay: 1s; }
            .astro-star:nth-child(4) { animation-delay: 1.5s; }
            .astro-star:nth-child(5) { animation-delay: 2s; }
        </style>
    </head>
    @php
        $code = (string) ($code ?? $exception?->getStatusCode() ?? '404');
    @endphp
    <body class="relative min-h-dvh overflow-hidden bg-background text-foreground antialiased">
        <!-- Starfield -->
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            @for ($i = 0; $i < 60; $i++)
                <span class="absolute block size-1 rounded-full bg-foreground/40"
                      style="left: {{ rand(0, 100) }}%; top: {{ rand(0, 100) }}%; animation: twinkle {{ rand(2, 5) }}s ease-in-out {{ rand(0, 30) / 10 }}s infinite;">
                </span>
            @endfor
        </div>

        <main class="relative mx-auto flex min-h-dvh max-w-7xl flex-col items-center justify-center gap-8 p-8 md:gap-12 md:p-16">
            <!-- Floating astronaut holding a tether strap -->
            <div class="mb-4 flex justify-center">
                <svg class="astro-float size-56 md:size-72" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Astronaut floating">
                    <defs>
                        <radialGradient id="helmetGlow" cx="50%" cy="35%" r="60%">
                            <stop offset="0%" stop-color="rgba(255,255,255,.55)" />
                            <stop offset="100%" stop-color="rgba(255,255,255,.05)" />
                        </radialGradient>
                        <linearGradient id="suitGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="currentColor" stop-opacity=".9" />
                            <stop offset="100%" stop-color="currentColor" stop-opacity=".55" />
                        </linearGradient>
                    </defs>

                    <!-- Tether strap (attached to the astronaut, swaying) -->
                    <g class="astro-strap">
                        <path d="M30 60 C 20 100, 55 130, 80 145" stroke="currentColor" stroke-opacity=".6" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="10 7" fill="none" />
                        <path d="M30 60 C 22 95, 50 125, 78 143" stroke="currentColor" stroke-opacity=".25" stroke-width="1.5" fill="none" />
                        <rect x="22" y="48" width="16" height="14" rx="3" fill="currentColor" fill-opacity=".7" />
                    </g>

                    <!-- Arm reaching to hold strap -->
                    <path d="M95 105 C 88 118, 82 132, 79 143" stroke="url(#suitGrad)" stroke-width="9" stroke-linecap="round" />
                    <circle cx="78" cy="144" r="5" fill="currentColor" />

                    <!-- Body -->
                    <ellipse cx="105" cy="110" rx="26" ry="34" fill="url(#suitGrad)" />
                    <rect x="98" y="100" width="14" height="18" rx="3" fill="currentColor" fill-opacity=".35" />
                    <circle cx="101" cy="105" r="2.2" fill="currentColor" />
                    <circle cx="109" cy="105" r="2.2" fill="currentColor" />

                    <!-- Backpack -->
                    <rect x="124" y="88" width="16" height="30" rx="4" fill="currentColor" fill-opacity=".5" />

                    <!-- Helmet -->
                    <circle cx="105" cy="70" r="24" fill="url(#helmetGlow)" stroke="currentColor" stroke-opacity=".8" stroke-width="3" />
                    <circle cx="105" cy="70" r="17" fill="currentColor" fill-opacity=".15" />
                    <ellipse cx="98" cy="62" rx="5" ry="3" fill="currentColor" fill-opacity=".35" transform="rotate(-20 98 62)" />
                    <path d="M92 78 C 96 84, 110 84, 116 78" stroke="currentColor" stroke-opacity=".5" stroke-width="2.5" stroke-linecap="round" fill="none" />

                    <!-- Other arm drifting -->
                    <path d="M118 112 C 130 118, 138 126, 142 134" stroke="url(#suitGrad)" stroke-width="8" stroke-linecap="round" />
                    <circle cx="143" cy="136" r="4.5" fill="currentColor" />

                    <!-- Legs -->
                    <path d="M95 142 C 90 156, 92 166, 96 174" stroke="url(#suitGrad)" stroke-width="9" stroke-linecap="round" />
                    <path d="M115 142 C 122 154, 126 164, 130 172" stroke="url(#suitGrad)" stroke-width="9" stroke-linecap="round" />
                    <rect x="88" y="172" width="14" height="8" rx="4" fill="currentColor" fill-opacity=".8" />
                    <rect x="124" y="170" width="14" height="8" rx="4" fill="currentColor" fill-opacity=".8" />

                    <!-- Surrounding sparkles -->
                    <circle class="astro-star" cx="160" cy="50" r="2" fill="currentColor" />
                    <circle class="astro-star" cx="45" cy="140" r="1.6" fill="currentColor" />
                    <circle class="astro-star" cx="170" cy="150" r="1.8" fill="currentColor" />
                    <circle class="astro-star" cx="60" cy="40" r="1.5" fill="currentColor" />
                    <circle class="astro-star" cx="145" cy="90" r="1.4" fill="currentColor" />
                </svg>
            </div>

            <div class="text-center">
                <p class="mb-1 text-sm font-semibold uppercase tracking-widest text-primary/60">Error {{ $code }}</p>
                <h1 class="mb-2 text-4xl font-bold md:text-5xl">@yield('heading')</h1>
                <p class="mx-auto max-w-md text-muted-foreground">@yield('message')</p>

                <div class="mt-6 flex flex-wrap items-center justify-center gap-4 md:mt-8">
                    <a href="{{ url('/') }}" class="inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                        Go Back Home
                    </a>
                    <a href="{{ url()->previous() ?: url('/') }}" class="inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-md border border-input bg-background px-4 py-2 text-sm font-medium transition-colors hover:bg-accent hover:text-accent-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 19l-7-7m0 0l7-7M3 12h18" />
                        </svg>
                        <span>Go Back</span>
                    </a>
                    <a href="mailto:support@codeleap.test" class="inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-md border border-input bg-background px-4 py-2 text-sm font-medium transition-colors hover:bg-accent hover:text-accent-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                        <span>Contact Us</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </main>
    </body>
</html>
