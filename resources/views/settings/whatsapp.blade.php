@extends('layouts.app')
@section('title', 'Conexion WhatsApp')
@section('subtitle', 'Conecta WhatsApp para enviar codigos y mensajes a los clientes')

@section('content')
<div class="mx-auto max-w-2xl" x-data="whatsappConnection()" x-init="init()">
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
            <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Volver al Panel
        </a>
    </div>

    @if(session('success'))
    <div class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700 ring-1 ring-emerald-600/20">
        {{ session('success') }}
    </div>
    @endif

    {{-- ESTADO DE CONEXION --}}
    <div class="mb-6 rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#25D366]/10">
                    <svg class="h-6 w-6 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                </div>
                <div>
                    <p class="text-base font-semibold text-gray-900">Estado de la conexion</p>
                    <p class="text-sm" :class="statusColor" x-text="statusLabel">Consultando...</p>
                </div>
            </div>
            <span class="mt-1 inline-flex h-3 w-3 shrink-0 rounded-full" :class="statusDot"></span>
        </div>

        <template x-if="state === 'unconfigured'">
            <p class="mt-4 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-700 ring-1 ring-amber-600/20">
                Aun no has configurado las credenciales. Completa el formulario de abajo y guarda para empezar.
            </p>
        </template>

        {{-- QR PARA CONECTAR --}}
        <template x-if="qrImage && state !== 'open'">
            <div class="mt-5 flex flex-col items-center rounded-lg border border-dashed border-gray-300 bg-gray-50 p-5">
                <p class="mb-3 text-center text-sm font-medium text-gray-700">Escanea este codigo con WhatsApp</p>
                <img :src="qrImage" alt="Codigo QR de WhatsApp" class="h-56 w-56 rounded-lg bg-white p-2 shadow-sm">
                <template x-if="pairingCode">
                    <p class="mt-3 text-xs text-gray-500">O usa el codigo: <span class="font-mono font-bold tracking-widest text-gray-800" x-text="pairingCode"></span></p>
                </template>
                <ol class="mt-4 w-full max-w-xs space-y-1 text-xs text-gray-500">
                    <li>1. Abre WhatsApp en tu telefono</li>
                    <li>2. Toca <b>Ajustes -&gt; Dispositivos vinculados</b></li>
                    <li>3. Toca <b>Vincular un dispositivo</b> y escanea</li>
                </ol>
            </div>
        </template>

        {{-- CONECTADO --}}
        <template x-if="state === 'open'">
            <div class="mt-4 rounded-lg bg-emerald-50 px-3 py-2.5 text-sm text-emerald-700 ring-1 ring-emerald-600/20">
                WhatsApp esta conectado y listo para enviar mensajes.
            </div>
        </template>

        <div class="mt-5 flex flex-wrap gap-2">
            <button type="button" @click="refresh()" :disabled="loading" class="inline-flex items-center gap-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 disabled:opacity-50">
                <svg class="h-4 w-4" :class="loading ? 'animate-spin' : ''" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182"/></svg>
                Actualizar estado
            </button>
            <button type="button" @click="generateQr()" :disabled="loading || !configured" x-show="state !== 'open'" class="inline-flex items-center gap-1.5 rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm bg-platform bg-platform-hover disabled:opacity-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625h1.5v1.5h-1.5v-1.5ZM18 14.625h1.5v1.5H18v-1.5ZM13.5 19.125h1.5v1.5h-1.5v-1.5ZM18 19.125h1.5v1.5H18v-1.5Z"/></svg>
                <span x-text="qrImage ? 'Regenerar QR' : 'Conectar WhatsApp'"></span>
            </button>
            <button type="button" @click="disconnect()" :disabled="loading" x-show="state === 'open'" class="inline-flex items-center gap-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-red-600 shadow-sm ring-1 ring-inset ring-red-200 hover:bg-red-50 disabled:opacity-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                Desconectar
            </button>
        </div>
        <p class="mt-2 text-xs" :class="messageColor" x-text="message"></p>
    </div>

    {{-- CREDENCIALES --}}
    <form action="{{ route('admin.whatsapp.update') }}" method="POST" class="space-y-6 rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        @csrf
        @method('PUT')

        <div>
            <h3 class="text-base font-semibold text-gray-900 mb-1">Credenciales de conexion</h3>
            <p class="text-xs text-gray-500 mb-4">Se usan para conectarse a tu servidor de Evolution API (WhatsApp). Puedes obtenerlas del panel de tu proveedor de Evolution API.</p>

            <div class="space-y-4">
                <div>
                    <label for="whatsapp_url" class="block text-sm font-medium text-gray-700">URL del servidor (Evolution API)</label>
                    <input type="url" name="whatsapp_url" id="whatsapp_url" value="{{ old('whatsapp_url', $settings['whatsapp_url']) }}" placeholder="https://tu-servidor-evolution.com" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm font-mono">
                    @error('whatsapp_url')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="whatsapp_key" class="block text-sm font-medium text-gray-700">API Key</label>
                    <div class="relative mt-1" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" name="whatsapp_key" id="whatsapp_key" value="{{ old('whatsapp_key', $settings['whatsapp_key']) }}" placeholder="Tu API Key de Evolution" class="block w-full rounded-lg border-gray-300 pr-10 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm font-mono">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600">
                            <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                            <svg x-show="show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                    @error('whatsapp_key')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="whatsapp_instance" class="block text-sm font-medium text-gray-700">Nombre de la instancia</label>
                    <input type="text" name="whatsapp_instance" id="whatsapp_instance" value="{{ old('whatsapp_instance', $settings['whatsapp_instance']) }}" placeholder="dekredit" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm font-mono">
                    <p class="mt-1 text-xs text-gray-400">El identificador de la instancia de WhatsApp en tu servidor Evolution.</p>
                    @error('whatsapp_instance')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-gray-200 pt-6">
            <button type="button" @click="testConnection()" :disabled="loading" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 disabled:opacity-50">Probar conexion</button>
            <button type="submit" class="rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm bg-platform bg-platform-hover">Guardar credenciales</button>
        </div>
    </form>
</div>

<script>
function whatsappConnection() {
    return {
        state: @json($isConfigured ? 'loading' : 'unconfigured'),
        configured: @json($isConfigured),
        loading: false,
        qrImage: null,
        pairingCode: null,
        message: '',
        messageColor: 'text-gray-400',
        _poll: null,

        get statusLabel() {
            return {
                loading: 'Consultando estado...',
                open: 'Conectado',
                connecting: 'Esperando escaneo del QR...',
                close: 'Desconectado',
                unconfigured: 'Sin configurar',
                not_found: 'Instancia no encontrada',
                unauthorized: 'API Key invalida',
                error: 'Error de conexion',
            }[this.state] || 'Desconocido';
        },
        get statusColor() {
            if (this.state === 'open') return 'text-emerald-600';
            if (this.state === 'connecting') return 'text-amber-600';
            if (['error','not_found','unauthorized'].includes(this.state)) return 'text-red-600';
            return 'text-gray-500';
        },
        get statusDot() {
            if (this.state === 'open') return 'bg-emerald-500';
            if (this.state === 'connecting') return 'bg-amber-400 animate-pulse';
            if (['error','not_found','unauthorized'].includes(this.state)) return 'bg-red-500';
            return 'bg-gray-300';
        },

        init() {
            if (this.configured) this.refresh();
        },

        async refresh() {
            if (!this.configured) return;
            this.loading = true;
            try {
                const res = await fetch('{{ route('admin.whatsapp.status') }}', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                this.state = data.state || 'error';
                if (!data.success && data.error) this.setMessage(data.error, 'text-red-600');
                else this.message = '';
                if (this.state === 'open') { this.qrImage = null; this.stopPolling(); }
            } catch (e) {
                this.state = 'error';
                this.setMessage('No se pudo consultar el estado.', 'text-red-600');
            } finally {
                this.loading = false;
            }
        },

        async generateQr() {
            this.loading = true;
            this.setMessage('Generando codigo QR...', 'text-gray-400');
            try {
                const res = await fetch('{{ route('admin.whatsapp.qr') }}', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                if (data.success && data.qr) {
                    this.qrImage = data.qr;
                    this.pairingCode = data.pairing_code || null;
                    this.state = 'connecting';
                    this.message = '';
                    this.startPolling();
                } else if (data.state === 'open') {
                    this.state = 'open';
                    this.qrImage = null;
                    this.setMessage('WhatsApp ya esta conectado.', 'text-emerald-600');
                } else {
                    this.setMessage(data.error || 'No se pudo generar el QR.', 'text-red-600');
                }
            } catch (e) {
                this.setMessage('No se pudo generar el QR.', 'text-red-600');
            } finally {
                this.loading = false;
            }
        },

        async testConnection() {
            this.loading = true;
            this.setMessage('Probando conexion...', 'text-gray-400');
            try {
                const res = await fetch('{{ route('admin.whatsapp.test') }}', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                });
                const data = await res.json();
                this.configured = data.state !== 'unconfigured';
                this.state = data.state || 'error';
                if (data.success) this.setMessage('Conexion exitosa con el servidor.', 'text-emerald-600');
                else this.setMessage(data.error || 'No se pudo conectar.', 'text-red-600');
            } catch (e) {
                this.setMessage('No se pudo conectar. Guarda las credenciales primero.', 'text-red-600');
            } finally {
                this.loading = false;
            }
        },

        async disconnect() {
            if (!confirm('Seguro que quieres desconectar WhatsApp?')) return;
            this.loading = true;
            try {
                const res = await fetch('{{ route('admin.whatsapp.disconnect') }}', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                });
                const data = await res.json();
                if (data.success) { this.state = 'close'; this.qrImage = null; this.setMessage('WhatsApp desconectado.', 'text-gray-500'); }
                else this.setMessage(data.error || 'No se pudo desconectar.', 'text-red-600');
            } catch (e) {
                this.setMessage('Error al desconectar.', 'text-red-600');
            } finally {
                this.loading = false;
            }
        },

        setMessage(msg, color) { this.message = msg; this.messageColor = color; },

        startPolling() {
            this.stopPolling();
            this._poll = setInterval(() => this.refresh(), 4000);
        },
        stopPolling() {
            if (this._poll) { clearInterval(this._poll); this._poll = null; }
        },
    };
}
</script>
@endsection
