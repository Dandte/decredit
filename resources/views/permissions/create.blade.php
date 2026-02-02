@extends('layouts.app')
@section('title', 'Nuevo Permiso')
@section('subtitle', 'Crear un nuevo permiso del sistema')
@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('admin.permissions.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
            <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Volver a Permisos
        </a>
    </div>
    <form action="{{ route('admin.permissions.store') }}" method="POST" class="space-y-6 rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nombre del Permiso *</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Ej: crear.usuarios, editar.creditos, ver.reportes" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            <p class="mt-1 text-xs text-gray-400">Usa formato con puntos para organizar: modulo.accion (ej: usuarios.crear, creditos.aprobar)</p>
        </div>
        <div class="flex justify-end gap-3 border-t border-gray-200 pt-6">
            <a href="{{ route('admin.permissions.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancelar</a>
            <button type="submit" class="rounded-md bg-platform px-3 py-2 text-sm font-semibold text-white shadow-sm bg-platform-hover">Guardar</button>
        </div>
    </form>
</div>
@endsection
