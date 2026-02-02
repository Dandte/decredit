@extends('layouts.app')
@section('title', 'Mi Perfil')
@section('subtitle', 'Administra tu informacion personal y seguridad')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
            <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Volver al Panel
        </a>
    </div>

    <!-- Informacion del Perfil -->
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="text-lg font-semibold text-gray-900 mb-1">Informacion del Perfil</h2>
        <p class="text-sm text-gray-500 mb-4">Actualiza tu nombre y correo electronico.</p>

        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('patch')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Correo Electronico</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-sm text-gray-800">
                            Tu correo no esta verificado.
                            <button form="send-verification" class="underline text-sm font-medium" style="color: var(--platform-color);">
                                Reenviar verificacion.
                            </button>
                        </p>
                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium text-sm" style="color: var(--platform-accent);">
                                Se ha enviado un nuevo enlace de verificacion.
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="rounded-md px-4 py-2 text-sm font-semibold text-white shadow-sm bg-platform bg-platform-hover">Guardar</button>
                @if (session('status') === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">Guardado.</p>
                @endif
            </div>
        </form>
    </div>

    <!-- Cambiar Contrasena -->
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="text-lg font-semibold text-gray-900 mb-1">Cambiar Contrasena</h2>
        <p class="text-sm text-gray-500 mb-4">Usa una contrasena segura y unica.</p>

        <form method="post" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('put')

            <div>
                <label for="update_password_current_password" class="block text-sm font-medium text-gray-700">Contrasena Actual</label>
                <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                @error('current_password', 'updatePassword')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="update_password_password" class="block text-sm font-medium text-gray-700">Nueva Contrasena</label>
                <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                @error('password', 'updatePassword')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="update_password_password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar Contrasena</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                @error('password_confirmation', 'updatePassword')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="rounded-md px-4 py-2 text-sm font-semibold text-white shadow-sm bg-platform bg-platform-hover">Actualizar Contrasena</button>
                @if (session('status') === 'password-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">Guardado.</p>
                @endif
            </div>
        </form>
    </div>

    <!-- Eliminar Cuenta -->
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="text-lg font-semibold text-gray-900 mb-1">Eliminar Cuenta</h2>
        <p class="text-sm text-gray-500 mb-4">Una vez eliminada, todos tus datos seran borrados permanentemente.</p>

        <div x-data="{ showModal: false }">
            <button @click="showModal = true" type="button" class="rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">
                Eliminar Cuenta
            </button>

            <!-- Modal -->
            <div x-show="showModal" x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
                <div class="fixed inset-0 bg-gray-500/75" @click="showModal = false"></div>
                <div class="relative bg-white rounded-xl p-6 shadow-xl max-w-md w-full">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Estas seguro?</h3>
                    <p class="text-sm text-gray-500 mb-4">Una vez eliminada tu cuenta, todos los datos seran borrados permanentemente. Ingresa tu contrasena para confirmar.</p>

                    <form method="post" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('delete')

                        <div class="mb-4">
                            <label for="delete_password" class="block text-sm font-medium text-gray-700 mb-1">Contrasena</label>
                            <input id="delete_password" name="password" type="password" placeholder="Tu contrasena"
                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm">
                            @error('password', 'userDeletion')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" @click="showModal = false" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancelar</button>
                            <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">Eliminar Cuenta</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
