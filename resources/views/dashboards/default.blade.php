@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="flex min-h-[60vh] items-center justify-center">
    <div class="text-center">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-zinc-100">
            <svg class="h-8 w-8 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
        </div>
        <h1 class="mt-4 text-xl font-semibold text-zinc-900">Bienvenido a Decredit</h1>
        <p class="mt-2 text-sm text-zinc-500">Tu cuenta no tiene un rol asignado. Contacta al administrador.</p>
    </div>
</div>
@endsection
