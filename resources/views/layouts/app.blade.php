<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $platformName ?? 'DEKREDIT' }} - @yield('title', 'Dashboard')</title>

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

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        .bg-platform { background-color: var(--platform-color); }
        .bg-platform-hover:hover { background-color: color-mix(in srgb, var(--platform-color) 85%, white); }
        .bg-platform-accent { background-color: var(--platform-accent); }
        .text-platform { color: var(--platform-color); }
        .text-platform-accent { color: var(--platform-accent); }
        .text-platform-text { color: var(--platform-text); }
        .border-platform { border-color: var(--platform-color); }
        .ring-platform { --tw-ring-color: var(--platform-color); }

        .chat-transition { transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out; }

        @keyframes typing {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        .typing-indicator span {
            display: inline-block;
            width: 6px;
            height: 6px;
            background-color: var(--platform-color);
            border-radius: 50%;
            animation: typing 1s infinite;
            margin: 0 2px;
        }
        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
    </style>

    @stack('styles')
</head>
<body class="h-screen bg-slate-50 antialiased overflow-hidden" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR -->
        @auth
            @include('components.sidebar')
        @endauth

        <!-- MAIN CONTENT WRAPPER -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden min-w-0">

            <!-- HEADER -->
            @auth
            <header class="h-16 md:h-20 bg-white border-b border-slate-200 flex items-center justify-between px-4 md:px-8 flex-shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <!-- Hamburger Button (Mobile) -->
                    <button @click="sidebarOpen = true" class="md:hidden flex-shrink-0 text-slate-600 hover:text-slate-900 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-lg md:text-2xl font-bold text-slate-900 tracking-tight truncate">@yield('title', 'Dashboard')</h1>
                        <p class="text-xs text-slate-500 truncate">@yield('subtitle', '')</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 md:gap-4 flex-shrink-0">
                    @yield('header-action')
                </div>
            </header>
            @endauth

            <!-- SCROLLABLE CONTENT -->
            <main class="flex-1 overflow-y-auto bg-slate-50 p-4 md:p-8">
                @if(session('success'))
                <div class="mb-4 rounded-lg border p-4 text-sm max-w-6xl mx-auto" style="background-color: color-mix(in srgb, var(--platform-accent) 10%, white); border-color: color-mix(in srgb, var(--platform-accent) 30%, white); color: color-mix(in srgb, var(--platform-color) 80%, black);">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700 max-w-6xl mx-auto">
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
