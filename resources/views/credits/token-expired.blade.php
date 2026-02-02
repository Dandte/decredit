<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $platformName ?? 'DEKREDIT' }} - Enlace no disponible</title>

    @if($platformIcon ?? null)
        <link rel="icon" href="{{ Storage::url($platformIcon) }}">
    @else
        <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='16' fill='{{ urlencode($platformColor ?? '#064E3B') }}'/><rect x='18' y='15' width='12' height='45' rx='3' fill='white'/><path d='M34 40L49 60H65L45 35Z' fill='white'/><path d='M34 33L53 15H69L45 30Z' fill='{{ urlencode($platformAccent ?? '#22C55E') }}'/></svg>" type="image/svg+xml">
    @endif

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Manrope', sans-serif; }
        :root {
            --platform-color: {{ $platformColor ?? '#064E3B' }};
            --platform-accent: {{ $platformAccent ?? '#22C55E' }};
            --platform-text: {{ $platformText ?? '#0F172A' }};
        }
        .bg-platform { background-color: var(--platform-color); }
    </style>
</head>
<body class="min-h-screen bg-slate-50 antialiased">
    <div class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <!-- Background -->
        <div class="absolute inset-0 bg-platform h-1/2 w-full top-0 left-0 z-0"></div>

        <!-- Card -->
        <div class="relative z-10 w-full max-w-md bg-white p-8 md:p-10 rounded-3xl shadow-2xl border border-slate-100 mx-4 text-center">
            <!-- Logo -->
            <div class="mb-6">
                @if($platformLogoDark ?? null)
                    <img src="{{ Storage::url($platformLogoDark) }}" alt="{{ $platformName ?? 'Logo' }}" class="h-10 mx-auto object-contain">
                @else
                    <svg class="mx-auto" width="160" height="38" viewBox="0 0 350 80" fill="none">
                        <g transform="translate(0, 10)">
                            <rect x="0" y="0" width="16" height="60" rx="4" fill="{{ $platformColor ?? '#064E3B' }}"/>
                            <path d="M22 34L42 60H64L38 30L22 34Z" fill="{{ $platformColor ?? '#064E3B' }}"/>
                            <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $platformAccent ?? '#22C55E' }}"/>
                        </g>
                        <text x="85" y="55" font-family="'Manrope', sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="{{ $platformText ?? '#0F172A' }}">{{ strtoupper($platformName ?? 'DEKREDIT') }}</text>
                    </svg>
                @endif
            </div>

            <!-- Icon -->
            <div class="w-16 h-16 mx-auto rounded-2xl flex items-center justify-center mb-4 bg-red-50">
                <svg class="w-8 h-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m0 0v2m0-2h2m-2 0H10m-4.343-5.657a8 8 0 1111.314 0L12 21l-6.343-6.657z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636a9 9 0 010 12.728M5.636 5.636a9 9 0 000 12.728"/></svg>
            </div>

            <h1 class="text-xl font-extrabold text-slate-900 mb-2">Enlace no disponible</h1>
            <p class="text-sm text-slate-500 mb-6">Este enlace ya fue utilizado o ha expirado. Por seguridad, cada enlace de solicitud solo puede usarse una vez.</p>

            <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 space-y-3">
                <p class="text-sm font-bold text-slate-700">Que puedes hacer:</p>
                <ul class="text-xs text-slate-500 text-left space-y-2">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Contacta a tu asesor para que genere un nuevo enlace.
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Si ya completaste el formulario, tu solicitud esta en proceso.
                    </li>
                </ul>
            </div>

            <a href="{{ url('/') }}" class="inline-block mt-6 text-sm font-bold transition hover:opacity-80" style="color: var(--platform-color);">Ir al inicio</a>
        </div>

        <!-- Footer -->
        <div class="absolute bottom-6 w-full text-center z-10 pointer-events-none">
            <p class="text-[10px] uppercase tracking-widest font-bold opacity-60" style="color: rgba(255,255,255,0.7);">&copy; {{ date('Y') }} {{ strtoupper($platformName ?? 'DEKREDIT') }}</p>
        </div>
    </div>
</body>
</html>
