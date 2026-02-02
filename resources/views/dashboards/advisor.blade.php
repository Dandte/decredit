@extends('layouts.app')
@section('title', 'Mi Panel')
@section('subtitle', 'Hola {{ Auth::user()->name }}, gestiona tus solicitudes.')

@section('header-action')
<a href="{{ route('credits.create') }}" class="flex items-center gap-2 px-5 rounded-lg font-bold shadow-lg transition" style="background-color: var(--accent); color: var(--pc);" onmouseenter="this.style.opacity='0.9'" onmouseleave="this.style.opacity='1'">
    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Nueva Solicitud
</a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto" style="display: flex; flex-direction: column; gap: 2rem;">

    {{-- SECCION 1: ACCION PRINCIPAL --}}
    <a href="{{ route('credits.create') }}" class="rounded-2xl p-6 text-white relative overflow-hidden shadow-xl transition group cursor-pointer" style="background-color: var(--pc);">
        <div class="absolute right-0 top-0 w-64 h-64 rounded-full blur-3xl transition" style="background-color: var(--accent); opacity: 0.2; transform: translate(50%, -50%);"></div>
        <div class="relative z-10" style="display: flex; align-items: center; gap: 1.5rem;">
            <div class="p-3 rounded-xl" style="background: rgba(255,255,255,0.1); backdrop-filter: blur(12px);">
                <svg class="w-8 h-8" style="color: var(--accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold mb-1">Nueva Solicitud de Credito</h3>
                <p class="text-sm" style="color: rgba(255,255,255,0.7);">Iniciar un nuevo financiamiento para tu cliente.</p>
            </div>
        </div>
    </a>

    {{-- SECCION 2: STATS --}}
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
        {{-- Mis Solicitudes --}}
        <a href="{{ route('credits.index') }}" class="bg-white p-6 rounded-2xl shadow-sm transition cursor-pointer" style="border: 1px solid #f1f5f9;" onmouseenter="this.style.borderColor='var(--accent)'" onmouseleave="this.style.borderColor='#f1f5f9'">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #fff7ed; color: #ea580c;">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <span class="text-slate-400 text-xs font-semibold uppercase">Mis Solicitudes</span>
            </div>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['my_credits'] }} <span class="text-sm font-normal text-slate-400">total</span></p>
        </a>

        {{-- Mis Clientes --}}
        <a href="{{ route('clients.index') }}" class="bg-white p-6 rounded-2xl shadow-sm transition cursor-pointer" style="border: 1px solid #f1f5f9;" onmouseenter="this.style.borderColor='var(--accent)'" onmouseleave="this.style.borderColor='#f1f5f9'">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: #f0fdfa; color: #0d9488;">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <span class="text-slate-400 text-xs font-semibold uppercase">Mis Clientes</span>
            </div>
            <p class="text-2xl font-bold text-slate-900">{{ $stats['my_clients'] }} <span class="text-sm font-normal text-slate-400">registrados</span></p>
        </a>
    </div>

    {{-- SECCION 3: HERRAMIENTAS --}}
    <div>
        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Herramientas</h3>
        <a href="{{ route('catalog.index') }}" class="bg-white p-6 rounded-2xl shadow-sm transition cursor-pointer" style="display: flex; align-items: center; justify-content: space-between; border: 1px solid #f1f5f9;" onmouseenter="this.style.borderColor='var(--accent)'" onmouseleave="this.style.borderColor='#f1f5f9'">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background-color: #fefce8; color: #ca8a04;">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900">Catalogo de Celulares</h4>
                    <p class="text-xs text-slate-500">Ver celulares disponibles para financiar</p>
                </div>
            </div>
            <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

</div>
@endsection
