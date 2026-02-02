@extends('layouts.app')
@section('title', 'Panel de Empresa')
@section('subtitle', '{{ Auth::user()->company->name }} - Administracion')

@section('header-action')
<a href="{{ route('credits.create') }}" class="flex items-center gap-2 px-5 rounded-lg font-bold shadow-lg transition" style="background-color: var(--accent); color: var(--pc);" onmouseenter="this.style.opacity='0.9'" onmouseleave="this.style.opacity='1'">
    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Nueva Solicitud
</a>
@endsection

@section('content')
<div class="max-w-6xl mx-auto" style="display: flex; flex-direction: column; gap: 2rem;">

    {{-- SECCION 1: ACCIONES CRITICAS --}}
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
        {{-- Solicitudes de Credito (Hero) --}}
        <a href="{{ route('credits.index') }}" class="rounded-2xl p-6 text-white relative overflow-hidden shadow-xl transition group cursor-pointer" style="background-color: var(--pc);">
            <div class="absolute right-0 top-0 w-64 h-64 rounded-full blur-3xl transition" style="background-color: var(--accent); opacity: 0.2; transform: translate(50%, -50%);"></div>
            <div class="relative z-10" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div class="p-3 rounded-xl" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(12px);">
                        <svg class="w-8 h-8" style="color: var(--accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded" style="background-color: var(--accent); color: var(--pc);">{{ $stats['total_credits'] }} total</span>
                </div>
                <div class="mt-6">
                    <h3 class="text-2xl font-bold mb-1">Solicitudes de Credito</h3>
                    <p class="text-sm" style="color: rgba(255,255,255,0.7);">Gestionar todas las solicitudes de tu empresa.</p>
                </div>
            </div>
        </a>

        {{-- Pendientes --}}
        <a href="{{ route('credits.index') }}" class="bg-white rounded-2xl p-6 shadow-sm relative overflow-hidden group cursor-pointer transition" style="border-left: 4px solid #f59e0b;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <div class="p-3 rounded-xl" style="background-color: #fffbeb;">
                    <svg class="w-6 h-6" style="color: #d97706;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                @if($stats['pending_credits'] > 0)
                <span style="display: flex; position: relative; height: 12px; width: 12px;">
                    <span style="position: absolute; display: inline-flex; height: 100%; width: 100%; border-radius: 9999px; background-color: #fbbf24; opacity: 0.75; animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite;"></span>
                    <span style="position: relative; display: inline-flex; border-radius: 9999px; height: 12px; width: 12px; background-color: #f59e0b;"></span>
                </span>
                @endif
            </div>
            <div class="mt-2">
                <span class="text-4xl font-extrabold text-slate-900">{{ $stats['pending_credits'] }}</span>
                <h3 class="text-lg font-bold text-slate-800 leading-tight">Pendientes</h3>
                <p class="text-xs text-slate-400 mt-1">{{ $stats['pending_credits'] > 0 ? 'Requieren revision.' : 'Todo al dia.' }}</p>
            </div>
        </a>
    </div>

    {{-- SECCION 2: GRID OPERATIVO --}}
    <div>
        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Gestion de Recursos</h3>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem;">
            {{-- Clientes --}}
            <a href="{{ route('clients.index') }}" class="bg-white p-6 rounded-2xl shadow-sm transition cursor-pointer" style="border: 1px solid #f1f5f9;" onmouseenter="this.style.borderColor='var(--accent)'" onmouseleave="this.style.borderColor='#f1f5f9'">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #f0fdfa; color: #0d9488;">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <span class="text-slate-400 text-xs font-semibold uppercase">Clientes</span>
                </div>
                <p class="text-2xl font-bold text-slate-900">{{ $stats['total_clients'] }} <span class="text-sm font-normal text-slate-400">Registrados</span></p>
            </a>

            {{-- Sucursales --}}
            <a href="{{ route('branches.index') }}" class="bg-white p-6 rounded-2xl shadow-sm transition cursor-pointer" style="border: 1px solid #f1f5f9;" onmouseenter="this.style.borderColor='var(--accent)'" onmouseleave="this.style.borderColor='#f1f5f9'">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #faf5ff; color: #9333ea;">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                    </div>
                    <span class="text-slate-400 text-xs font-semibold uppercase">Sucursales</span>
                </div>
                <p class="text-2xl font-bold text-slate-900">{{ $stats['total_branches'] }} <span class="text-sm font-normal text-slate-400">Activas</span></p>
            </a>

            {{-- Asesores --}}
            <a href="{{ route('branches.index') }}" class="bg-white p-6 rounded-2xl shadow-sm transition cursor-pointer" style="border: 1px solid #f1f5f9;" onmouseenter="this.style.borderColor='var(--accent)'" onmouseleave="this.style.borderColor='#f1f5f9'">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #eff6ff; color: #2563eb;">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <span class="text-slate-400 text-xs font-semibold uppercase">Asesores</span>
                </div>
                <p class="text-2xl font-bold text-slate-900">{{ $stats['total_advisors'] }} <span class="text-sm font-normal text-slate-400">Activos</span></p>
            </a>

            {{-- Catalogo --}}
            <a href="{{ route('catalog.index') }}" class="bg-white p-6 rounded-2xl shadow-sm transition cursor-pointer" style="border: 1px solid #f1f5f9;" onmouseenter="this.style.borderColor='var(--accent)'" onmouseleave="this.style.borderColor='#f1f5f9'">
                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #fefce8; color: #ca8a04;">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="text-slate-400 text-xs font-semibold uppercase">Catalogo</span>
                </div>
                <p class="text-2xl font-bold text-slate-900">{{ $stats['catalog_products'] }} <span class="text-sm font-normal text-slate-400">Celulares</span></p>
            </a>
        </div>
    </div>

</div>
@endsection
