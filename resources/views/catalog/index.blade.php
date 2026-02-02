@extends('layouts.app')
@section('title', 'Catalogo de Celulares')
@section('subtitle', 'Gestiona los celulares disponibles para financiamiento')

@section('header-action')
@if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
<a href="{{ route('categories.index') }}" class="hidden sm:inline-flex items-center rounded-lg bg-white px-3 md:px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition">
    <svg class="-ml-0.5 mr-1.5 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z"/></svg>
    Categorias
</a>
<a href="{{ route('catalog.create') }}" class="inline-flex items-center rounded-lg bg-platform px-3 md:px-4 py-2 text-sm font-semibold text-white shadow-sm bg-platform-hover transition">
    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    <span class="hidden sm:inline">Nuevo Celular</span>
</a>
@endif
@endsection

@section('content')
<div class="space-y-6">
    @if($categories->count() > 0)
    <div class="flex flex-wrap items-center gap-2">
        <span class="text-sm font-medium text-gray-700">Filtrar por categoria:</span>
        <a href="{{ route('catalog.index') }}" class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ !request('category') ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Todas
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('catalog.index', ['category' => $cat->id]) }}" class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium {{ request('category') == $cat->id ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            {{ $cat->name }}
        </a>
        @endforeach
    </div>
    @endif

    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nombre</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Modelo</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Codigo</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Categoria</th>
                        @if(auth()->user()->hasRole('admin'))
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Empresa</th>
                        @endif
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Precio Venta</th>
                        <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Seguridad</th>
                        <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Estado</th>
                        @if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $product->model }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 font-mono">{{ $product->code }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">
                            @if($product->category)
                                <span class="inline-flex items-center rounded-full bg-purple-50 px-2 py-1 text-xs font-medium text-purple-700">{{ $product->category->name }}</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        @if(auth()->user()->hasRole('admin'))
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $product->company->name }}</td>
                        @endif
                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm font-medium text-gray-900">${{ number_format($product->sale_price ?? 0, 2) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-center">
                            @include('components.security-badge', ['level' => $product->security_level])
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-center">
                            @include('components.status-badge', ['status' => $product->status])
                        </td>
                        @if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
                        <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                            <a href="{{ route('catalog.edit', $product) }}" class="text-emerald-600 hover:text-emerald-900">Editar</a>
                            <form action="{{ route('catalog.toggle-status', $product) }}" method="POST" class="inline ml-3">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="{{ $product->status === 'active' ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900' }}">
                                    {{ $product->status === 'active' ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-sm text-gray-500">No hay productos en el catalogo</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
        <div class="border-t border-gray-200 px-4 py-3">{{ $products->links() }}</div>
        @endif
    </div>
</div>
@endsection
