@extends('layouts.app')
@section('title', 'Editar Celular')
@section('subtitle', 'Modificar datos del celular')

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('catalog.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
            <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Volver al Catalogo
        </a>
    </div>

    <form action="{{ route('catalog.update', $catalogProduct) }}" method="POST" class="space-y-6 rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        @csrf
        @method('PUT')
        @include('catalog._form', ['product' => $catalogProduct])
        <div class="flex justify-end gap-3 border-t border-gray-200 pt-6">
            <a href="{{ route('catalog.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancelar</a>
            <button type="submit" class="rounded-md bg-platform px-3 py-2 text-sm font-semibold text-white shadow-sm bg-platform-hover">Actualizar</button>
        </div>
    </form>
</div>
@endsection
