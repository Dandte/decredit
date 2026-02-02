<nav class="bg-platform" style="border-bottom: 1px solid rgba(255,255,255,0.15);">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            {{-- Logo --}}
            <div class="flex items-center gap-x-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-x-2">
                    @if($platformLogo)
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg overflow-hidden bg-white/20">
                            <img src="{{ Storage::url($platformLogo) }}" alt="{{ $platformName ?? 'Dekredit' }}" class="h-full w-full object-cover">
                        </div>
                        <span class="text-lg font-extrabold text-white tracking-tight">{{ $platformName ?? 'Dekredit' }}</span>
                    @else
                        {{-- Logo completo: isotipo + DEKREDIT + tagline (version blanca) --}}
                        <svg width="180" height="40" viewBox="0 0 350 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g transform="translate(0, 10)">
                                <rect x="0" y="0" width="16" height="60" rx="4" fill="#FFFFFF"/>
                                <path d="M22 34L42 60H64L38 30L22 34Z" fill="#FFFFFF"/>
                                <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $platformAccent ?? '#22C55E' }}"/>
                            </g>
                            <text x="85" y="55" font-family="'Manrope', Arial, sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="#FFFFFF">DEKREDIT</text>
                            <text x="86" y="70" font-family="'Manrope', Arial, sans-serif" font-weight="600" font-size="9" letter-spacing="3" fill="rgba(255,255,255,0.5)">SOLUCIONES FINANCIERAS</text>
                        </svg>
                    @endif
                </a>

                {{-- Breadcrumb separator + company info --}}
                @if(Auth::user()->company)
                <span class="hidden sm:block" style="color: rgba(255,255,255,0.4);">|</span>
                <span class="hidden sm:block text-sm" style="color: rgba(255,255,255,0.7);">
                    {{ Auth::user()->company->name }}
                    @if(Auth::user()->branch)
                        <span style="color: rgba(255,255,255,0.4);">/</span> {{ Auth::user()->branch->name }}
                    @endif
                </span>
                @endif
            </div>

            {{-- Right side --}}
            <div class="flex items-center gap-x-3" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-x-2 rounded-lg px-2 py-1.5 text-sm text-white transition" style="--tw-bg-opacity: 0;" onmouseenter="this.style.backgroundColor='rgba(255,255,255,0.1)'" onmouseleave="this.style.backgroundColor='transparent'">
                    <div class="flex h-7 w-7 items-center justify-center rounded-full bg-white/20 text-xs font-medium text-white">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <span class="hidden sm:block font-medium text-white">{{ Auth::user()->name }}</span>
                    <svg class="h-4 w-4" style="color: rgba(255,255,255,0.6);" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>

                <div x-show="open" @click.away="open = false" x-cloak
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-4 top-14 z-50 w-48 origin-top-right rounded-lg bg-white py-1 shadow-lg ring-1 ring-zinc-900/5">
                    <div class="px-4 py-2 border-b border-zinc-100">
                        <p class="text-xs text-zinc-500">{{ Auth::user()->roles->first()?->name ?? 'Sin rol' }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-x-2 px-4 py-2 text-sm text-zinc-700 hover:bg-zinc-50">
                        <svg class="h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                        Mi Perfil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-x-2 px-4 py-2 text-left text-sm text-zinc-700 hover:bg-zinc-50">
                            <svg class="h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                            Cerrar Sesion
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
