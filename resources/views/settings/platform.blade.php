@extends('layouts.app')
@section('title', 'Ajustes de Plataforma')
@section('subtitle', 'Personaliza la identidad visual de ' . ($platformName ?? 'Dekredit'))

@section('content')
<div class="mx-auto max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
            <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Volver al Panel
        </a>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8 rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        @csrf
        @method('PUT')

        {{-- SECCION: LOGOS --}}
        <div>
            <h3 class="text-base font-semibold text-gray-900 mb-1">Logos e Iconos</h3>
            <p class="text-xs text-gray-500 mb-4">Configura los diferentes logos que se usan en la plataforma.</p>

            <div class="space-y-6">

                {{-- Logo Principal (Sidebar - fondo oscuro) --}}
                <div class="rounded-lg border border-gray-200 p-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo del Sidebar</label>
                    <p class="text-xs text-gray-400 mb-3">Se muestra en el sidebar sobre fondo oscuro. Usa un logo claro/blanco.</p>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <div id="logo_preview" class="flex h-14 w-44 shrink-0 items-center justify-center rounded-lg bg-platform overflow-hidden px-3">
                            @if($settings['platform_logo'])
                                <img src="{{ Storage::url($settings['platform_logo']) }}" alt="Logo Sidebar" class="h-10 max-w-[160px] object-contain">
                            @else
                                <svg width="140" height="32" viewBox="0 0 350 80" fill="none">
                                    <g transform="translate(0, 10)">
                                        <rect x="0" y="0" width="16" height="60" rx="4" fill="#FFFFFF"/>
                                        <path d="M22 34L42 60H64L38 30L22 34Z" fill="#FFFFFF"/>
                                        <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $settings['platform_accent'] }}"/>
                                    </g>
                                    <text x="85" y="55" font-family="'Manrope', sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="#FFFFFF">{{ strtoupper($settings['platform_name']) }}</text>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="platform_logo" id="platform_logo" accept="image/*,.svg" class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100" onchange="previewImg(this, 'logo_preview')">
                            <p class="mt-1 text-xs text-gray-400">PNG, JPG o SVG. Maximo 2MB.</p>
                            @if($settings['platform_logo'])
                            <label class="mt-2 inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                                <input type="checkbox" name="remove_platform_logo" value="1" class="rounded border-gray-300 text-red-600"> Eliminar
                            </label>
                            @endif
                        </div>
                    </div>
                    @error('platform_logo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Logo Dark (Login, paginas claras) --}}
                <div class="rounded-lg border border-gray-200 p-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo para Paginas Claras</label>
                    <p class="text-xs text-gray-400 mb-3">Se muestra en el login y paginas con fondo claro. Usa un logo oscuro/con color.</p>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <div id="logo_dark_preview" class="flex h-14 w-44 shrink-0 items-center justify-center rounded-lg bg-gray-50 border border-gray-200 overflow-hidden px-3">
                            @if($settings['platform_logo_dark'])
                                <img src="{{ Storage::url($settings['platform_logo_dark']) }}" alt="Logo Dark" class="h-10 max-w-[160px] object-contain">
                            @else
                                <svg width="140" height="32" viewBox="0 0 350 80" fill="none">
                                    <g transform="translate(0, 10)">
                                        <rect x="0" y="0" width="16" height="60" rx="4" fill="{{ $settings['platform_color'] }}"/>
                                        <path d="M22 34L42 60H64L38 30L22 34Z" fill="{{ $settings['platform_color'] }}"/>
                                        <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $settings['platform_accent'] }}"/>
                                    </g>
                                    <text x="85" y="55" font-family="'Manrope', sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="{{ $settings['platform_text'] }}">{{ strtoupper($settings['platform_name']) }}</text>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="platform_logo_dark" id="platform_logo_dark" accept="image/*,.svg" class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100" onchange="previewImg(this, 'logo_dark_preview')">
                            <p class="mt-1 text-xs text-gray-400">PNG, JPG o SVG. Maximo 2MB.</p>
                            @if($settings['platform_logo_dark'])
                            <label class="mt-2 inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                                <input type="checkbox" name="remove_platform_logo_dark" value="1" class="rounded border-gray-300 text-red-600"> Eliminar
                            </label>
                            @endif
                        </div>
                    </div>
                    @error('platform_logo_dark')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Icono (Favicon / Pestana) --}}
                <div class="rounded-lg border border-gray-200 p-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Icono de la Pagina (Favicon)</label>
                    <p class="text-xs text-gray-400 mb-3">Se muestra en la pestana del navegador. Usa un icono cuadrado.</p>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <div id="icon_preview" class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-platform overflow-hidden">
                            @if($settings['platform_icon'])
                                <img src="{{ Storage::url($settings['platform_icon']) }}" alt="Icono" class="h-10 w-10 object-contain">
                            @else
                                <svg width="28" height="28" viewBox="0 0 70 60" fill="none">
                                    <rect x="0" y="0" width="16" height="60" rx="4" fill="#FFFFFF"/>
                                    <path d="M22 34L42 60H64L38 30L22 34Z" fill="#FFFFFF"/>
                                    <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $settings['platform_accent'] }}"/>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="platform_icon" id="platform_icon" accept="image/*,.svg,.ico" class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100" onchange="previewImg(this, 'icon_preview')">
                            <p class="mt-1 text-xs text-gray-400">PNG, SVG o ICO. Maximo 1MB. Recomendado: 32x32 o 64x64px.</p>
                            @if($settings['platform_icon'])
                            <label class="mt-2 inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                                <input type="checkbox" name="remove_platform_icon" value="1" class="rounded border-gray-300 text-red-600"> Eliminar
                            </label>
                            @endif
                        </div>
                    </div>
                    @error('platform_icon')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Nombre de la plataforma --}}
        <div>
            <label for="platform_name" class="block text-sm font-medium text-gray-700">Nombre de la plataforma</label>
            <input type="text" name="platform_name" id="platform_name" value="{{ old('platform_name', $settings['platform_name']) }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            @error('platform_name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- SECCION: PALETA CROMATICA --}}
        <div>
            <h3 class="text-base font-semibold text-gray-900 mb-1">Paleta Cromatica</h3>
            <p class="text-xs text-gray-500 mb-4">Los 3 colores que definen la identidad visual de la plataforma.</p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                {{-- Deep Forest (Primario) --}}
                <div class="rounded-lg border border-gray-200 p-4">
                    <div class="flex items-center gap-3 mb-3">
                        <input type="color" name="platform_color" id="platform_color" value="{{ old('platform_color', $settings['platform_color']) }}" class="h-10 w-10 cursor-pointer rounded-lg border border-gray-300 p-0.5" onchange="document.getElementById('color_hex').value = this.value; updatePreviews();">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Deep Forest</p>
                            <p class="text-[10px] text-gray-400 uppercase">Solidez / Base</p>
                        </div>
                    </div>
                    <input type="text" id="color_hex" value="{{ old('platform_color', $settings['platform_color']) }}" class="block w-full rounded-md border-gray-300 font-mono text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-center" oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)){document.getElementById('platform_color').value=this.value; updatePreviews();}">
                    @error('platform_color')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Fintech Lime (Acento) --}}
                <div class="rounded-lg border border-gray-200 p-4">
                    <div class="flex items-center gap-3 mb-3">
                        <input type="color" name="platform_accent" id="platform_accent" value="{{ old('platform_accent', $settings['platform_accent']) }}" class="h-10 w-10 cursor-pointer rounded-lg border border-gray-300 p-0.5" onchange="document.getElementById('accent_hex').value = this.value; updatePreviews();">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Fintech Lime</p>
                            <p class="text-[10px] text-gray-400 uppercase">Crecimiento / Tech</p>
                        </div>
                    </div>
                    <input type="text" id="accent_hex" value="{{ old('platform_accent', $settings['platform_accent']) }}" class="block w-full rounded-md border-gray-300 font-mono text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-center" oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)){document.getElementById('platform_accent').value=this.value; updatePreviews();}">
                    @error('platform_accent')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slate Black (Texto) --}}
                <div class="rounded-lg border border-gray-200 p-4">
                    <div class="flex items-center gap-3 mb-3">
                        <input type="color" name="platform_text" id="platform_text" value="{{ old('platform_text', $settings['platform_text']) }}" class="h-10 w-10 cursor-pointer rounded-lg border border-gray-300 p-0.5" onchange="document.getElementById('text_hex').value = this.value; updatePreviews();">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Slate Black</p>
                            <p class="text-[10px] text-gray-400 uppercase">Texto / Neutral</p>
                        </div>
                    </div>
                    <input type="text" id="text_hex" value="{{ old('platform_text', $settings['platform_text']) }}" class="block w-full rounded-md border-gray-300 font-mono text-xs shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-center" oninput="if(/^#[0-9A-Fa-f]{6}$/.test(this.value)){document.getElementById('platform_text').value=this.value; updatePreviews();}">
                    @error('platform_text')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Restaurar colores de marca --}}
            <div class="mt-3">
                <button type="button" onclick="resetBrandColors()" class="inline-flex items-center gap-1.5 text-xs text-gray-400 hover:text-gray-600 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182"/></svg>
                    Restaurar colores originales DEKREDIT
                </button>
            </div>
        </div>

        {{-- Vista previa --}}
        <div>
            <h3 class="text-base font-semibold text-gray-900 mb-1">Vista previa</h3>
            <p class="text-xs text-gray-500 mb-4">Asi se vera la paleta aplicada en el sistema.</p>

            <div class="space-y-3">
                {{-- Preview Sidebar --}}
                <div id="sidebar_preview" class="flex items-center gap-3 rounded-lg px-4 py-3" style="background-color: {{ $settings['platform_color'] }};">
                    @if($settings['platform_logo'])
                        <img src="{{ Storage::url($settings['platform_logo']) }}" alt="Logo" class="h-8 max-w-[140px] object-contain">
                    @else
                        <svg width="120" height="28" viewBox="0 0 350 80" fill="none">
                            <g transform="translate(0, 10)">
                                <rect x="0" y="0" width="16" height="60" rx="4" fill="#FFFFFF"/>
                                <path d="M22 34L42 60H64L38 30L22 34Z" fill="#FFFFFF"/>
                                <path id="preview_accent_arrow" d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $settings['platform_accent'] }}"/>
                            </g>
                            <text x="85" y="55" font-family="'Manrope', sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="#FFFFFF">{{ strtoupper($settings['platform_name']) }}</text>
                        </svg>
                    @endif
                </div>

                {{-- Preview botones y texto --}}
                <div class="flex items-center gap-3 rounded-lg border border-gray-200 p-4">
                    <div id="preview_btn_primary" class="rounded-lg px-4 py-2 text-xs font-semibold text-white" style="background-color: {{ $settings['platform_color'] }};">Primario</div>
                    <div id="preview_btn_accent" class="rounded-lg px-4 py-2 text-xs font-semibold text-white" style="background-color: {{ $settings['platform_accent'] }};">Acento</div>
                    <span id="preview_text_sample" class="text-sm font-semibold" style="color: {{ $settings['platform_text'] }};">Texto neutral</span>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-gray-200 pt-6">
            <a href="{{ route('dashboard') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Cancelar</a>
            <button type="submit" class="rounded-md px-3 py-2 text-sm font-semibold text-white shadow-sm bg-platform bg-platform-hover">Guardar Cambios</button>
        </div>
    </form>
</div>

<script>
function updatePreviews() {
    var color = document.getElementById('platform_color').value;
    var accent = document.getElementById('platform_accent').value;
    var text = document.getElementById('platform_text').value;

    // Sidebar preview
    document.getElementById('sidebar_preview').style.backgroundColor = color;
    var arrow = document.getElementById('preview_accent_arrow');
    if (arrow) arrow.setAttribute('fill', accent);

    // Logo preview background
    document.getElementById('logo_preview').style.backgroundColor = color;

    // Buttons preview
    document.getElementById('preview_btn_primary').style.backgroundColor = color;
    document.getElementById('preview_btn_accent').style.backgroundColor = accent;
    document.getElementById('preview_text_sample').style.color = text;
}

function resetBrandColors() {
    document.getElementById('platform_color').value = '#064E3B';
    document.getElementById('color_hex').value = '#064E3B';
    document.getElementById('platform_accent').value = '#22C55E';
    document.getElementById('accent_hex').value = '#22C55E';
    document.getElementById('platform_text').value = '#0F172A';
    document.getElementById('text_hex').value = '#0F172A';
    updatePreviews();
}

function previewImg(input, containerId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var container = document.getElementById(containerId);
            container.innerHTML = '<img src="' + e.target.result + '" alt="Preview" class="h-10 max-w-full object-contain">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
