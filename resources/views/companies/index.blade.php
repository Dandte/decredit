@extends('layouts.app')
@section('title', 'Empresas')
@section('subtitle', 'Gestiona las empresas financieras de la plataforma')

@section('header-action')
<a href="{{ route('admin.companies.create') }}" class="inline-flex items-center rounded-lg bg-platform px-3 md:px-4 py-2 text-sm font-semibold text-white shadow-sm bg-platform-hover transition">
    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    <span class="hidden sm:inline">Nueva Empresa</span>
</a>
@endsection

@section('content')
<div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nombre</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">RFC</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Email</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Sucursales</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Usuarios</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Estado</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($companies as $company)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">
                        {{ $company->name }}
                        @if($company->legal_name)
                        <span class="block text-xs text-gray-400">{{ $company->legal_name }}</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $company->rfc ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $company->email ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-center text-sm text-gray-600">{{ $company->branches_count }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-center text-sm text-gray-600">{{ $company->users_count }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-center">
                        @include('components.status-badge', ['status' => $company->status])
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                        <a href="{{ route('admin.companies.edit', $company) }}" class="text-emerald-600 hover:text-emerald-900">Editar</a>
                        <form action="{{ route('admin.companies.toggle-status', $company) }}" method="POST" class="inline ml-3">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-{{ $company->status === 'active' ? 'red' : 'green' }}-600 hover:text-{{ $company->status === 'active' ? 'red' : 'green' }}-900">
                                {{ $company->status === 'active' ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No hay empresas registradas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($companies->hasPages())
    <div class="border-t border-gray-200 px-4 py-3">
        {{ $companies->links() }}
    </div>
    @endif
</div>
@endsection
