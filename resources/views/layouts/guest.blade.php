<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $platformName ?? 'DEKREDIT' }} - @yield('title', 'Autenticacion')</title>

    @if($platformIcon ?? null)
        <link rel="icon" href="{{ Storage::url($platformIcon) }}">
    @else
        <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='16' fill='{{ urlencode($platformColor ?? '#064E3B') }}'/><rect x='18' y='15' width='12' height='45' rx='3' fill='white'/><path d='M34 40L49 60H65L45 35Z' fill='white'/><path d='M34 33L53 15H69L45 30Z' fill='{{ urlencode($platformAccent ?? '#22C55E') }}'/></svg>" type="image/svg+xml">
    @endif

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Manrope', sans-serif; }
        :root {
            --platform-color: {{ $platformColor ?? '#064E3B' }};
            --platform-accent: {{ $platformAccent ?? '#22C55E' }};
            --platform-text: {{ $platformText ?? '#0F172A' }};
        }
        .bg-platform { background-color: var(--platform-color); }
        .bg-platform-hover:hover { background-color: color-mix(in srgb, var(--platform-color) 85%, white); }
        .bg-platform-accent { background-color: var(--platform-accent); }
        .text-platform { color: var(--platform-color); }
        .text-platform-accent { color: var(--platform-accent); }
        .text-platform-text { color: var(--platform-text); }
    </style>
</head>
<body class="min-h-screen bg-slate-50 antialiased">
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <!-- Background Decorativo -->
        <div class="absolute inset-0 bg-platform clip-slant h-2/3 w-full top-0 left-0 z-0"></div>
        <div class="absolute top-0 right-0 w-full h-full bg-gradient-to-bl from-white/10 to-transparent opacity-50 z-0"></div>

        <!-- Card -->
        <div class="relative z-10 w-full max-w-md bg-white p-6 md:p-8 rounded-3xl shadow-2xl border border-slate-100 mx-4">
            <!-- Logo -->
            <div class="text-center mb-6">
                <a href="{{ url('/') }}" class="inline-flex items-center justify-center mb-2">
                    @if($platformLogoDark ?? null)
                        <img src="{{ Storage::url($platformLogoDark) }}" alt="{{ $platformName ?? 'Logo' }}" class="h-12 max-w-[220px] object-contain">
                    @else
                        <svg width="180" height="42" viewBox="0 0 350 80" fill="none">
                            <g transform="translate(0, 10)">
                                <rect x="0" y="0" width="16" height="60" rx="4" fill="{{ $platformColor ?? '#064E3B' }}"/>
                                <path d="M22 34L42 60H64L38 30L22 34Z" fill="{{ $platformColor ?? '#064E3B' }}"/>
                                <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $platformAccent ?? '#22C55E' }}"/>
                            </g>
                            <text x="85" y="55" font-family="'Manrope', sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="{{ $platformText ?? '#0F172A' }}">{{ strtoupper($platformName ?? 'DEKREDIT') }}</text>
                        </svg>
                    @endif
                </a>
            </div>

            {{ $slot }}
        </div>

        <!-- Footer -->
        <div class="absolute bottom-6 w-full text-center z-10 pointer-events-none">
            <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold opacity-80">&copy; {{ date('Y') }} {{ strtoupper($platformName ?? 'DEKREDIT') }} Fintech S.A.</p>
        </div>
    </div>
</body>
</html>
