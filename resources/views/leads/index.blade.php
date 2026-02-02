@extends('layouts.app')

@section('title', 'Prospectos')
@section('subtitle', 'Clientes interesados desde la pagina publica.')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">Total</p>
            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border-l-4 border-blue-500 shadow-sm">
            <p class="text-xs font-bold text-blue-500 uppercase">Nuevos</p>
            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['new'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border-l-4 border-amber-500 shadow-sm">
            <p class="text-xs font-bold text-amber-500 uppercase">Contactados</p>
            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['contacted'] }}</p>
        </div>
        <div class="bg-white p-4 rounded-xl border-l-4 shadow-sm" style="border-color: var(--platform-accent);">
            <p class="text-xs font-bold uppercase" style="color: var(--platform-accent);">Convertidos</p>
            <p class="text-2xl font-extrabold text-slate-900">{{ $stats['converted'] }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.leads.index') }}" class="flex flex-col md:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, telefono, email, ciudad..." class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-slate-400">
            </div>
            <select name="status" class="bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none">
                <option value="">Todos los estados</option>
                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Nuevos</option>
                <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contactados</option>
                <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Convertidos</option>
                <option value="discarded" {{ request('status') == 'discarded' ? 'selected' : '' }}>Descartados</option>
            </select>
            <button type="submit" class="bg-platform text-white px-6 py-2.5 rounded-lg font-bold text-sm transition hover:opacity-90">Filtrar</button>
            @if(request('search') || request('status'))
            <a href="{{ route('admin.leads.index') }}" class="text-slate-500 hover:text-slate-700 px-4 py-2.5 text-sm font-medium">Limpiar</a>
            @endif
        </form>
    </div>

    <!-- Flash -->
    @if(session('success'))
    <div class="p-4 rounded-xl text-sm font-medium" style="background-color: color-mix(in srgb, var(--platform-accent) 10%, white); color: var(--platform-color); border: 1px solid color-mix(in srgb, var(--platform-accent) 30%, transparent);">
        {{ session('success') }}
    </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50 text-left">
                        <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase">Nombre</th>
                        <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase">Telefono</th>
                        <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase hidden md:table-cell">Email</th>
                        <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase hidden lg:table-cell">Ciudad</th>
                        <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase hidden lg:table-cell">Mensaje</th>
                        <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase">Estado</th>
                        <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase hidden md:table-cell">Fecha</th>
                        <th class="px-4 py-3 text-xs font-bold text-slate-500 uppercase">Accion</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leads as $lead)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-4 py-3">
                            <p class="font-bold text-slate-900">{{ $lead->name }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <a href="https://wa.me/57{{ preg_replace('/[^0-9]/', '', $lead->phone) }}" target="_blank" class="font-medium hover:underline" style="color: var(--platform-color);">{{ $lead->phone }}</a>
                        </td>
                        <td class="px-4 py-3 text-slate-500 hidden md:table-cell">{{ $lead->email ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-500 hidden lg:table-cell">{{ $lead->city ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-500 hidden lg:table-cell">
                            <p class="truncate max-w-[200px]" title="{{ $lead->message }}">{{ $lead->message ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusColors = [
                                    'new' => 'bg-blue-100 text-blue-700',
                                    'contacted' => 'bg-amber-100 text-amber-700',
                                    'converted' => 'bg-green-100 text-green-700',
                                    'discarded' => 'bg-slate-100 text-slate-500',
                                ];
                                $statusLabels = [
                                    'new' => 'Nuevo',
                                    'contacted' => 'Contactado',
                                    'converted' => 'Convertido',
                                    'discarded' => 'Descartado',
                                ];
                            @endphp
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold {{ $statusColors[$lead->status] ?? 'bg-slate-100 text-slate-500' }}">
                                {{ $statusLabels[$lead->status] ?? $lead->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-400 text-xs hidden md:table-cell">{{ $lead->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01"/></svg>
                                </button>
                                <div x-show="open" @click.away="open = false" x-cloak x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-1 z-20">
                                    @foreach(['new' => 'Nuevo', 'contacted' => 'Contactado', 'converted' => 'Convertido', 'discarded' => 'Descartado'] as $status => $label)
                                        @if($lead->status !== $status)
                                        <form method="POST" action="{{ route('admin.leads.update-status', $lead) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-slate-50 transition {{ $statusColors[$status] ?? '' }} bg-transparent">
                                                Marcar: {{ $label }}
                                            </button>
                                        </form>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                <p class="text-slate-400 font-medium">No hay prospectos registrados</p>
                                <p class="text-slate-300 text-xs mt-1">Los formularios de la pagina publica apareceran aqui.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
        <div class="px-4 py-3 border-t border-slate-100">
            {{ $leads->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
