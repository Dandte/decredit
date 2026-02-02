@extends('layouts.app')
@section('title', 'Nueva Solicitud de Credito')
@section('subtitle', 'Genera una solicitud y comparte el enlace con el cliente.')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Back link -->
    <a href="{{ route('credits.index') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-slate-700 transition">
        <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Volver a Solicitudes
    </a>

    @if(session('success'))
    <div class="p-4 rounded-xl text-sm font-medium" style="background-color: color-mix(in srgb, var(--platform-accent) 10%, white); color: var(--platform-color); border: 1px solid color-mix(in srgb, var(--platform-accent) 30%, transparent);">
        {{ session('success') }}
    </div>
    @endif

    @if($latestDraft)
    {{-- ===== DRAFT EXISTS: Show QR + Options ===== --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-5 border-b border-slate-100" style="background: linear-gradient(135deg, var(--platform-color), color-mix(in srgb, var(--platform-color) 80%, black));">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-extrabold text-white">Solicitud Generada</h2>
                    <p class="text-sm text-white/70 mt-0.5">Folio: <span class="font-mono font-bold text-white/90">{{ $latestDraft->folio }}</span></p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white">Borrador</span>
                </div>
            </div>
        </div>

        <!-- QR + Options -->
        <div class="p-6 md:p-8" x-data="qrGenerator()" x-init="init()">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                <!-- QR Code -->
                <div class="flex flex-col items-center text-center space-y-4">
                    <p class="text-sm font-bold text-slate-600">Escanea con el celular del cliente</p>
                    <div id="qr-code" class="bg-white p-4 rounded-xl border-2 border-slate-100 inline-block"></div>
                    <p class="text-xs text-slate-400 max-w-[220px]">El cliente puede completar la solicitud desde su telefono.</p>
                </div>

                <!-- Options -->
                <div class="space-y-4">
                    <div class="text-center md:text-left">
                        <p class="text-sm font-bold text-slate-700 mb-1">O usa estas opciones:</p>
                    </div>

                    <!-- Open form button -->
                    <a href="{{ route('credits.public-form', $latestDraft->token) }}" class="flex items-center gap-3 w-full p-4 rounded-xl border-2 border-slate-200 hover:border-slate-300 bg-slate-50 hover:bg-slate-100 transition group">
                        <div class="flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center" style="background-color: color-mix(in srgb, var(--platform-accent) 15%, white);">
                            <svg class="w-5 h-5" style="color: var(--platform-color);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        </div>
                        <div class="flex-1 text-left">
                            <p class="text-sm font-bold text-slate-800 group-hover:text-slate-900">Abrir formulario</p>
                            <p class="text-xs text-slate-500">Completar la solicitud desde este dispositivo</p>
                        </div>
                        <svg class="w-5 h-5 text-slate-400 group-hover:text-slate-600 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <!-- Copy URL -->
                    <div class="flex items-center gap-2" x-data="{ copied: false }">
                        <input type="text" readonly value="{{ route('credits.public-form', $latestDraft->token) }}" class="flex-1 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2.5 text-xs text-slate-600 font-mono truncate focus:outline-none">
                        <button @click="navigator.clipboard.writeText('{{ route('credits.public-form', $latestDraft->token) }}'); copied = true; setTimeout(() => copied = false, 2000)" class="flex-shrink-0 px-4 py-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-sm font-bold text-slate-600 transition">
                            <span x-show="!copied">Copiar</span>
                            <span x-show="copied" x-cloak class="text-green-600">Copiado</span>
                        </button>
                    </div>

                    <!-- WhatsApp share -->
                    <a href="https://wa.me/?text={{ urlencode('Completa tu solicitud de credito aqui: ' . route('credits.public-form', $latestDraft->token)) }}" target="_blank" class="flex items-center justify-center gap-2 w-full p-3 rounded-xl bg-green-500 hover:bg-green-600 text-white font-bold text-sm transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Enviar por WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer: Generate new -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
            <p class="text-xs text-slate-400">Creada {{ $latestDraft->created_at->diffForHumans() }}</p>
            <form method="POST" action="{{ route('credits.generate-draft') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-bold transition hover:opacity-90 text-white" style="background-color: var(--platform-color);">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Generar otra solicitud
                </button>
            </form>
        </div>
    </div>

    @else
    {{-- ===== NO DRAFT: Show generate button ===== --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 md:p-12 text-center">
        <div class="max-w-md mx-auto space-y-6">
            <!-- Icon -->
            <div class="w-20 h-20 mx-auto rounded-2xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--platform-accent) 12%, white);">
                <svg class="w-10 h-10" style="color: var(--platform-color);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>

            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Crear Solicitud de Credito</h2>
                <p class="text-sm text-slate-500 mt-2">Se generara un formulario con un enlace unico que puedes compartir con el cliente o completar desde aqui.</p>
            </div>

            <!-- How it works -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-left">
                <div class="bg-slate-50 rounded-xl p-4">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-extrabold text-white mb-2" style="background-color: var(--platform-color);">1</div>
                    <p class="text-xs font-bold text-slate-700">Genera</p>
                    <p class="text-xs text-slate-500 mt-0.5">Se crea un borrador con enlace unico.</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-extrabold text-white mb-2" style="background-color: var(--platform-color);">2</div>
                    <p class="text-xs font-bold text-slate-700">Comparte</p>
                    <p class="text-xs text-slate-500 mt-0.5">QR, link o WhatsApp al cliente.</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-4">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-sm font-extrabold text-white mb-2" style="background-color: var(--platform-color);">3</div>
                    <p class="text-xs font-bold text-slate-700">Completa</p>
                    <p class="text-xs text-slate-500 mt-0.5">El formulario se llena desde cualquier dispositivo.</p>
                </div>
            </div>

            <!-- Generate button -->
            <form method="POST" action="{{ route('credits.generate-draft') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-8 py-3 rounded-xl text-base font-extrabold text-white transition hover:opacity-90 shadow-lg" style="background-color: var(--platform-color); box-shadow: 0 4px 14px color-mix(in srgb, var(--platform-color) 40%, transparent);">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Generar Nueva Solicitud
                </button>
            </form>
        </div>
    </div>
    @endif
</div>

{{-- QR Code Library --}}
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
function qrGenerator() {
    return {
        init() {
            const el = document.getElementById('qr-code');
            if (!el || el.dataset.rendered) return;
            el.dataset.rendered = 'true';
            el.innerHTML = '';
            const platformColor = getComputedStyle(document.documentElement).getPropertyValue('--platform-color').trim() || '#064E3B';
            const qr = new QRCode(el, {
                text: "{{ route('credits.public-form', $latestDraft->token ?? 'x') }}",
                width: 200,
                height: 200,
                colorDark: platformColor,
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.M
            });
            // qrcodejs genera canvas + img, quedarnos solo con img
            const observer = new MutationObserver(() => {
                const img = el.querySelector('img');
                if (img && img.src) {
                    observer.disconnect();
                    const canvas = el.querySelector('canvas');
                    if (canvas) canvas.remove();
                }
            });
            observer.observe(el, { childList: true, subtree: true, attributes: true });
        }
    }
}
</script>
@endsection
