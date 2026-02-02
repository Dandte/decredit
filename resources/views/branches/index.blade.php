@extends('layouts.app')
@section('title', 'Sucursales')
@section('subtitle', 'Gestiona las sucursales')

@section('header-action')
<a href="{{ route('branches.create') }}" class="inline-flex items-center rounded-lg bg-platform px-3 md:px-4 py-2 text-sm font-semibold text-white shadow-sm bg-platform-hover transition">
    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    <span class="hidden sm:inline">Nueva Sucursal</span>
</a>
@endsection

@section('content')
<div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nombre</th>
                    @if(auth()->user()->hasRole('admin'))
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Empresa</th>
                    @endif
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Ciudad</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Estado</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Asesores</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Clientes</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($branches as $branch)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $branch->name }}</td>
                    @if(auth()->user()->hasRole('admin'))
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $branch->company->name }}</td>
                    @endif
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $branch->city ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $branch->state ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-center text-sm text-gray-600">{{ $branch->users_count }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-center text-sm text-gray-600">{{ $branch->clients_count }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-center">
                        @include('components.status-badge', ['status' => $branch->status])
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                        <a href="{{ route('branches.edit', $branch) }}" class="text-emerald-600 hover:text-emerald-900">Editar</a>
                        <form action="{{ route('branches.toggle-status', $branch) }}" method="POST" class="inline ml-3">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="{{ $branch->status === 'active' ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900' }}">
                                {{ $branch->status === 'active' ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">No hay sucursales registradas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($branches->hasPages())
    <div class="border-t border-gray-200 px-4 py-3">{{ $branches->links() }}</div>
    @endif
</div>
@endsection
