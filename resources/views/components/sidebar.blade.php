@php
    $currentRoute = Route::currentRouteName() ?? '';
    $user = Auth::user();
    $pendingCredits = class_exists('\App\Models\CreditApplication')
        ? \App\Models\CreditApplication::whereIn('status', ['pending', 'submitted', 'in_review'])->count()
        : 0;
    $newLeads = class_exists('\App\Models\Lead')
        ? \App\Models\Lead::where('status', 'new')->count()
        : 0;
@endphp

<!-- Backdrop Oscuro para Moviles -->
<div
    x-show="sidebarOpen"
    x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="sidebarOpen = false"
    class="fixed inset-0 bg-slate-900/80 z-20 md:hidden backdrop-blur-sm"
    style="display: none;"
></div>

<!-- Sidebar -->
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-30 w-64 bg-platform text-white transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-auto flex flex-col flex-shrink-0 shadow-2xl"
>
    <!-- Logo Area -->
    <div class="h-16 md:h-20 flex items-center justify-between px-5 border-b border-white/10">
        <a href="{{ route('dashboard') }}" class="flex items-center min-w-0">
            @if($platformLogo ?? null)
                <img src="{{ Storage::url($platformLogo) }}" alt="{{ $platformName ?? 'Logo' }}" class="h-10 max-w-[180px] object-contain">
            @else
                <svg width="180" height="42" viewBox="0 0 350 80" fill="none">
                    <g transform="translate(0, 10)">
                        <rect x="0" y="0" width="16" height="60" rx="4" fill="#FFFFFF"/>
                        <path d="M22 34L42 60H64L38 30L22 34Z" fill="#FFFFFF"/>
                        <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $platformAccent ?? '#22C55E' }}"/>
                    </g>
                    <text x="85" y="55" font-family="'Manrope', sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="#FFFFFF">{{ strtoupper($platformName ?? 'DEKREDIT') }}</text>
                </svg>
            @endif
        </a>
        <!-- Boton Cerrar (Solo Movil) -->
        <button @click="sidebarOpen = false" class="md:hidden text-white/60 hover:text-white focus:outline-none flex-shrink-0">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- User Profile Mini -->
    <a href="{{ route('profile.edit') }}" class="px-5 py-4 flex items-center gap-3 border-b border-white/5 hover:bg-white/5 transition cursor-pointer">
        <div class="w-9 h-9 rounded-full bg-platform-accent flex items-center justify-center font-bold text-sm shadow-lg flex-shrink-0" style="color: var(--platform-color);">
            {{ $user ? strtoupper(substr($user->name, 0, 2)) : 'SA' }}
        </div>
        <div class="overflow-hidden flex-1">
            <p class="text-sm font-bold text-white leading-tight truncate">{{ $user->name ?? 'Usuario' }}</p>
            <p class="text-[10px] text-white/50 uppercase tracking-wider truncate">
                @if($user && $user->hasRole('admin')) Administrador
                @elseif($user && $user->hasRole('administrador_empresa')) Admin Empresa
                @else Asesor
                @endif
            </p>
        </div>
        <svg class="w-4 h-4 text-white/30 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </a>

    <!-- Navigation Links -->
    <nav class="flex-1 px-3 space-y-0.5 mt-4 overflow-y-auto">
        <p class="px-3 text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2">Principal</p>

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition {{ $currentRoute === 'dashboard' ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0" style="color: var(--platform-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            <span class="font-medium text-sm">Dashboard</span>
        </a>

        <!-- Solicitudes -->
        <a href="{{ route('credits.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition group {{ str_starts_with($currentRoute, 'credits.') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ str_starts_with($currentRoute, 'credits.') ? 'text-platform-accent' : 'text-white/40 group-hover:text-platform-accent' }}" style="{{ str_starts_with($currentRoute, 'credits.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="font-medium text-sm">Solicitudes</span>
            @if($pendingCredits > 0)
            <span class="ml-auto bg-amber-500 text-xs font-bold px-1.5 py-0.5 rounded-full" style="color: var(--platform-color);">{{ $pendingCredits }}</span>
            @endif
        </a>

        <!-- Catalogo -->
        <a href="{{ route('catalog.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition group {{ str_starts_with($currentRoute, 'catalog.') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ str_starts_with($currentRoute, 'catalog.') ? '' : 'text-white/40' }}" style="{{ str_starts_with($currentRoute, 'catalog.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
            <span class="font-medium text-sm">Catalogo</span>
        </a>

        <!-- Clientes -->
        <a href="{{ route('clients.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition group {{ str_starts_with($currentRoute, 'clients.') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ str_starts_with($currentRoute, 'clients.') ? '' : 'text-white/40' }}" style="{{ str_starts_with($currentRoute, 'clients.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span class="font-medium text-sm">Clientes</span>
        </a>

        @if(($user && $user->hasRole('admin')) || ($user && $user->hasRole('administrador_empresa')))
        <p class="px-3 text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2 mt-6">Administracion</p>

        @if($user->hasRole('admin'))
        <!-- Empresas (solo admin) -->
        <a href="{{ route('admin.companies.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition group {{ str_starts_with($currentRoute, 'admin.companies.') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ str_starts_with($currentRoute, 'admin.companies.') ? '' : 'text-white/40' }}" style="{{ str_starts_with($currentRoute, 'admin.companies.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            <span class="font-medium text-sm">Empresas</span>
        </a>

        <!-- Usuarios (solo admin) -->
        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition group {{ str_starts_with($currentRoute, 'admin.users.') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ str_starts_with($currentRoute, 'admin.users.') ? '' : 'text-white/40' }}" style="{{ str_starts_with($currentRoute, 'admin.users.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            <span class="font-medium text-sm">Usuarios</span>
        </a>

        <!-- Prospectos (solo admin) -->
        <a href="{{ route('admin.leads.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition group {{ str_starts_with($currentRoute, 'admin.leads.') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ str_starts_with($currentRoute, 'admin.leads.') ? '' : 'text-white/40' }}" style="{{ str_starts_with($currentRoute, 'admin.leads.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
            <span class="font-medium text-sm">Prospectos</span>
            @if($newLeads > 0)
            <span class="ml-auto bg-platform-accent text-xs font-bold px-1.5 py-0.5 rounded-full" style="background-color: var(--platform-accent); color: var(--platform-color);">{{ $newLeads }}</span>
            @endif
        </a>
        @endif

        <!-- Sucursales -->
        <a href="{{ route('branches.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition group {{ str_starts_with($currentRoute, 'branches.') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ str_starts_with($currentRoute, 'branches.') ? '' : 'text-white/40' }}" style="{{ str_starts_with($currentRoute, 'branches.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
            <span class="font-medium text-sm">Sucursales</span>
        </a>

        <!-- Categorias -->
        <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition group {{ str_starts_with($currentRoute, 'categories.') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ str_starts_with($currentRoute, 'categories.') ? '' : 'text-white/40' }}" style="{{ str_starts_with($currentRoute, 'categories.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
            <span class="font-medium text-sm">Categorias</span>
        </a>

        <!-- Marcas -->
        <a href="{{ route('brands.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition group {{ str_starts_with($currentRoute, 'brands.') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5 hover:text-white' }}">
            <svg class="w-5 h-5 flex-shrink-0 {{ str_starts_with($currentRoute, 'brands.') ? '' : 'text-white/40' }}" style="{{ str_starts_with($currentRoute, 'brands.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
            <span class="font-medium text-sm">Marcas</span>
        </a>
        @endif
    </nav>

    <!-- Sidebar Footer -->
    <div class="p-3 border-t border-white/10">
        @if($user && $user->hasRole('admin'))
        <a href="{{ route('admin.whatsapp.edit') }}" class="flex items-center gap-3 px-3 py-2 transition text-sm rounded-lg hover:bg-white/5 {{ str_starts_with($currentRoute, 'admin.whatsapp.') ? 'text-white bg-white/10' : 'text-white/50 hover:text-white' }}">
            <svg class="w-5 h-5" style="{{ str_starts_with($currentRoute, 'admin.whatsapp.') ? 'color: var(--platform-accent);' : '' }}" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Conexion WhatsApp
        </a>
        <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 px-3 py-2 transition text-sm rounded-lg hover:bg-white/5 {{ str_starts_with($currentRoute, 'admin.settings.') ? 'text-white bg-white/10' : 'text-white/50 hover:text-white' }}">
            <svg class="w-5 h-5" style="{{ str_starts_with($currentRoute, 'admin.settings.') ? 'color: var(--platform-accent);' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Ajustes
        </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="mt-0.5">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 px-3 py-2 text-white/50 hover:text-white transition text-sm rounded-lg hover:bg-white/5">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Cerrar Sesion
            </button>
        </form>
    </div>
</aside>
