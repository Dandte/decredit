@extends('layouts.app')
@section('title', 'Clientes')
@section('subtitle', 'Gestiona los clientes para financiamiento de celulares')

@section('header-action')
<a href="{{ route('clients.create') }}" class="inline-flex items-center rounded-lg bg-platform px-3 md:px-4 py-2 text-sm font-semibold text-white shadow-sm bg-platform-hover transition">
    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    <span class="hidden sm:inline">Nuevo Cliente</span>
</a>
@endsection

@section('content')
<div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nombre</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Telefono</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                    @if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Asesor</th>
                    @endif
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Sucursal</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Estado</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($clients as $client)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $client->full_name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $client->phone ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $client->email ?? '-' }}</td>
                    @if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $client->advisor?->name ?? '-' }}</td>
                    @endif
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $client->branch?->name ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-center">
                        @include('components.status-badge', ['status' => $client->status])
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                        <a href="{{ route('clients.edit', $client) }}" class="text-emerald-600 hover:text-emerald-900">Editar</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No hay clientes registrados</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($clients->hasPages())
    <div class="border-t border-gray-200 px-4 py-3">{{ $clients->links() }}</div>
    @endif
</div>
@endsection
