@extends('layouts.app')
@section('title', 'Categorias de Productos')
@section('subtitle', 'Organiza los celulares por gamas o categorias')

@section('header-action')
@if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
<a href="{{ route('categories.create') }}" class="inline-flex items-center rounded-lg bg-platform px-3 md:px-4 py-2 text-sm font-semibold text-white shadow-sm bg-platform-hover transition">
    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    <span class="hidden sm:inline">Nueva Categoria</span>
</a>
@endif
@endsection

@section('content')
<div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nombre</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Descripcion</th>
                    @if(auth()->user()->hasRole('admin'))
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Empresa</th>
                    @endif
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Productos</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Estado</th>
                    @if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($categories as $category)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $category->name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $category->description ?? '-' }}</td>
                    @if(auth()->user()->hasRole('admin'))
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $category->company->name }}</td>
                    @endif
                    <td class="whitespace-nowrap px-4 py-3 text-center text-sm text-gray-600">{{ $category->products_count }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-center">
                        @include('components.status-badge', ['status' => $category->status])
                    </td>
                    @if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
                    <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                        <a href="{{ route('categories.edit', $category) }}" class="text-emerald-600 hover:text-emerald-900">Editar</a>
                        <form action="{{ route('categories.toggle-status', $category) }}" method="POST" class="inline ml-3">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="{{ $category->status === 'active' ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900' }}">
                                {{ $category->status === 'active' ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">No hay categorias creadas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
    <div class="border-t border-gray-200 px-4 py-3">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
