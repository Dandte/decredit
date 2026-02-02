@extends('layouts.app')
@section('title', 'Continuar Solicitud')
@section('subtitle', $credit->folio)

@section('content')
<div x-data="continuationWizard()" x-cloak class="max-w-4xl mx-auto">

    {{-- Progress bar --}}
    <div class="mb-8">
        <div class="flex items-center justify-between mb-3">
            <template x-for="(label, idx) in stepLabels" :key="idx">
                <div class="flex items-center" :class="idx < stepLabels.length - 1 ? 'flex-1' : ''">
                    <div class="flex flex-col items-center">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300"
                             :class="step > idx + 1 ? 'bg-green-500 text-white' : (step === idx + 1 ? 'bg-platform text-white' : 'bg-gray-200 text-gray-500')">
                            <template x-if="step > idx + 1">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </template>
                            <template x-if="step <= idx + 1">
                                <span x-text="idx + 1"></span>
                            </template>
                        </div>
                        <span class="text-[10px] font-bold mt-1 text-center leading-tight"
                              :class="step >= idx + 1 ? 'text-platform' : 'text-gray-400'"
                              x-text="label"></span>
                    </div>
                    <template x-if="idx < stepLabels.length - 1">
                        <div class="flex-1 h-0.5 mx-2 mt-[-16px] transition-all duration-300"
                             :class="step > idx + 1 ? 'bg-green-500' : 'bg-gray-200'"></div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    {{-- Error alert --}}
    <template x-if="error">
        <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 flex items-start gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm text-red-700 font-medium" x-text="error"></p>
        </div>
    </template>

    {{-- Client info banner --}}
    <div class="mb-6 bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-wrap items-center gap-4 text-sm">
        <div class="flex items-center gap-2">
            <svg class="w-4 h-4 text-platform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span class="font-bold text-slate-800">{{ $credit->client_name }} {{ $credit->client_last_name }}</span>
        </div>
        <div class="flex items-center gap-2 text-slate-500">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
            <span>{{ $credit->document_type }} {{ $credit->document_number }}</span>
        </div>
        @if($credit->datacreditoReport)
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold
                {{ $credit->datacreditoReport->score >= 700 ? 'bg-green-100 text-green-800' : ($credit->datacreditoReport->score >= 500 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                Score: {{ $credit->datacreditoReport->score }}
            </span>
        </div>
        @endif
    </div>

    {{-- ==================== STEP 1: Product Selection ==================== --}}
    <div x-show="step === 1" x-transition class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="text-lg font-extrabold text-slate-900 mb-1">Seleccionar Producto</h2>
            <p class="text-sm text-slate-500 mb-4">Elige el celular que el cliente desea financiar.</p>

            {{-- Search and brand filter --}}
            <div class="flex flex-col sm:flex-row gap-3 mb-4">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" x-model="productSearch" placeholder="Buscar por nombre, modelo o codigo..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:border-transparent transition">
                </div>
                <div class="flex flex-wrap gap-2">
                    <button @click="brandFilter = ''" type="button"
                            class="px-3 py-2 rounded-lg text-xs font-bold transition-all"
                            :class="brandFilter === '' ? 'bg-platform text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                        Todas
                    </button>
                    <template x-for="brand in brands" :key="brand">
                        <button @click="brandFilter = brand" type="button"
                                class="px-3 py-2 rounded-lg text-xs font-bold transition-all"
                                :class="brandFilter === brand ? 'bg-platform text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                x-text="brand"></button>
                    </template>
                </div>
            </div>

            {{-- Products count --}}
            <p class="text-xs text-slate-400 mb-3">
                <span x-text="filteredProducts.length"></span> de <span x-text="allProducts.length"></span> productos
            </p>

            {{-- Product table --}}
            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-left">
                            <th class="px-4 py-3 font-bold text-slate-600 text-xs uppercase tracking-wider w-8"></th>
                            <th class="px-4 py-3 font-bold text-slate-600 text-xs uppercase tracking-wider">Producto</th>
                            <th class="px-4 py-3 font-bold text-slate-600 text-xs uppercase tracking-wider hidden sm:table-cell">Modelo</th>
                            <th class="px-4 py-3 font-bold text-slate-600 text-xs uppercase tracking-wider hidden md:table-cell">Marca</th>
                            <th class="px-4 py-3 font-bold text-slate-600 text-xs uppercase tracking-wider text-center">Seguridad</th>
                            <th class="px-4 py-3 font-bold text-slate-600 text-xs uppercase tracking-wider text-right">Precio</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="product in filteredProducts" :key="product.id">
                            <tr @click="selectProduct(product)"
                                class="cursor-pointer transition-colors"
                                :class="selectedProductId === product.id ? 'bg-slate-50 ring-2 ring-inset ring-[var(--platform-color)]' : 'hover:bg-slate-50'">
                                <td class="px-4 py-3">
                                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center flex-shrink-0"
                                         :class="selectedProductId === product.id ? 'border-[var(--platform-color)]' : 'border-slate-300'">
                                        <div class="w-2.5 h-2.5 rounded-full transition-opacity"
                                             style="background-color: var(--platform-color);"
                                             :class="selectedProductId === product.id ? 'opacity-100' : 'opacity-0'"></div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-bold text-slate-900" x-text="product.name"></p>
                                    <p class="text-xs text-slate-400 sm:hidden" x-text="product.model"></p>
                                </td>
                                <td class="px-4 py-3 text-slate-500 hidden sm:table-cell" x-text="product.model"></td>
                                <td class="px-4 py-3 hidden md:table-cell">
                                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600" x-text="product.brand_name || '-'"></span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="text-xs font-bold px-2 py-0.5 rounded-full"
                                          :class="product.security === 'alto' ? 'bg-green-100 text-green-700' : (product.security === 'medio' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')"
                                          x-text="product.security.charAt(0).toUpperCase() + product.security.slice(1)"></span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="font-extrabold text-platform" x-text="'$' + Number(product.price).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span>
                                </td>
                            </tr>
                        </template>
                        <template x-if="filteredProducts.length === 0">
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400 text-sm">
                                    No se encontraron productos con ese filtro.
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            {{-- Term + Down Payment + Summary --}}
            <template x-if="selectedProductId">
                <div class="space-y-4 mt-6">
                    {{-- Term selection --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Plazo de financiamiento</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="selectTerm(6)" type="button"
                                    class="rounded-xl border-2 p-4 text-center transition-all"
                                    :class="termFortnights === 6 ? 'border-platform bg-slate-50' : 'border-slate-200 hover:border-slate-300'">
                                <p class="text-2xl font-extrabold" :class="termFortnights === 6 ? 'text-platform' : 'text-slate-700'">6</p>
                                <p class="text-xs font-medium text-slate-500">quincenas (3 meses)</p>
                            </button>
                            <button @click="selectTerm(12)" type="button"
                                    class="rounded-xl border-2 p-4 text-center transition-all"
                                    :class="termFortnights === 12 ? 'border-platform bg-slate-50' : 'border-slate-200 hover:border-slate-300'">
                                <p class="text-2xl font-extrabold" :class="termFortnights === 12 ? 'text-platform' : 'text-slate-700'">12</p>
                                <p class="text-xs font-medium text-slate-500">quincenas (6 meses)</p>
                            </button>
                        </div>
                    </div>

                    {{-- Down payment input --}}
                    <template x-if="financialSummary.device_price">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1">Enganche</label>
                            <p class="text-xs text-slate-400 mb-2">
                                Minimo: $<span x-text="Number(financialSummary.down_payment_min).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span>
                                — Maximo: $<span x-text="Number(financialSummary.down_payment_max || financialSummary.device_price * 0.5).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span> (50%)
                                — Puedes ajustarlo para modificar las cuotas.
                            </p>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold">$</span>
                                <input type="number" x-model.number="customDownPayment"
                                       :min="financialSummary.down_payment_min"
                                       :max="financialSummary.down_payment_max || financialSummary.device_price * 0.5"
                                       step="1000"
                                       @input.debounce.500ms="recalculateWithDownPayment()"
                                       class="w-full pl-8 pr-4 py-3 rounded-xl border text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:border-transparent transition"
                                       :class="customDownPayment < financialSummary.down_payment_min || customDownPayment > (financialSummary.down_payment_max || financialSummary.device_price * 0.5) ? 'border-red-300 bg-red-50' : 'border-slate-200 bg-slate-50'">
                            </div>
                            <p x-show="customDownPayment < financialSummary.down_payment_min" class="text-xs text-red-500 mt-1 font-bold">
                                El enganche minimo es $<span x-text="Number(financialSummary.down_payment_min).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span>.
                            </p>
                            <p x-show="customDownPayment > (financialSummary.down_payment_max || financialSummary.device_price * 0.5)" class="text-xs text-red-500 mt-1 font-bold">
                                El enganche no puede superar el 50% del precio ($<span x-text="Number(financialSummary.down_payment_max || financialSummary.device_price * 0.5).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span>).
                            </p>
                        </div>
                    </template>

                    {{-- Financial summary --}}
                    <template x-if="financialSummary.device_price">
                        <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 space-y-3">
                            <p class="text-sm font-extrabold text-slate-800">Resumen financiero</p>
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div>
                                    <p class="text-slate-500 text-xs">Precio del celular</p>
                                    <p class="font-bold text-slate-800" x-text="'$' + Number(financialSummary.device_price).toLocaleString('es-CO', {minimumFractionDigits: 0})"></p>
                                </div>
                                <div>
                                    <p class="text-slate-500 text-xs">Enganche</p>
                                    <p class="font-bold text-slate-800" x-text="'$' + Number(financialSummary.down_payment).toLocaleString('es-CO', {minimumFractionDigits: 0})"></p>
                                </div>
                                <div>
                                    <p class="text-slate-500 text-xs">Monto financiado</p>
                                    <p class="font-bold text-platform" x-text="'$' + Number(financialSummary.financed_amount).toLocaleString('es-CO', {minimumFractionDigits: 0})"></p>
                                </div>
                                <div>
                                    <p class="text-slate-500 text-xs">Cuota quincenal</p>
                                    <p class="font-extrabold text-lg text-platform" x-text="'$' + Number(financialSummary.biweekly_payment).toLocaleString('es-CO', {minimumFractionDigits: 0})"></p>
                                </div>
                            </div>
                            <p class="text-[10px] text-slate-400">Plazo: <span x-text="financialSummary.term_fortnights"></span> quincenas | Sin intereses</p>
                        </div>
                    </template>

                    <button @click="submitStep1()" :disabled="loading || !financialSummary.device_price || customDownPayment < financialSummary.down_payment_min || customDownPayment > (financialSummary.down_payment_max || financialSummary.device_price * 0.5)"
                            class="w-full btn-platform py-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2">
                        <template x-if="loading"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg></template>
                        Continuar con verificacion
                    </button>
                </div>
            </template>
        </div>
    </div>

    {{-- ==================== STEP 2: Identity Verification (Veriff) ==================== --}}
    <div x-show="step === 2" x-transition class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="text-lg font-extrabold text-slate-900 mb-1">Verificacion de Identidad</h2>
            <p class="text-sm text-slate-500 mb-6">Es necesario verificar la identidad del cliente antes de continuar.</p>

            {{-- Back button --}}
            <button @click="goBack()" class="mb-4 text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Paso anterior
            </button>

            {{-- Already verified --}}
            <template x-if="veriffVerified">
                <div class="text-center py-8">
                    <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <p class="text-lg font-extrabold text-green-700 mb-1">Identidad verificada</p>
                    <p class="text-sm text-slate-500 mb-6">La identidad del cliente ya fue verificada exitosamente.</p>
                    <button @click="step = 3" class="btn-platform py-3 px-8 rounded-xl text-sm font-bold transition">
                        Continuar al resumen
                    </button>
                </div>
            </template>

            {{-- Not yet verified --}}
            <template x-if="!veriffVerified">
                <div class="text-center py-6">
                    <template x-if="veriffStatus === 'idle'">
                        <div>
                            <div class="w-20 h-20 mx-auto rounded-full bg-blue-50 flex items-center justify-center mb-4">
                                <svg class="w-10 h-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                            </div>
                            <p class="text-sm text-slate-600 mb-2">Datos del cliente</p>
                            <p class="font-bold text-slate-800 mb-1">{{ $credit->client_name }} {{ $credit->client_last_name }}</p>
                            <p class="text-sm text-slate-500 mb-6">{{ $credit->document_type }} {{ $credit->document_number }}</p>
                            <button @click="startVeriff()" :disabled="loading"
                                    class="btn-platform py-3 px-8 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 mx-auto">
                                <template x-if="loading"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg></template>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                Iniciar verificacion de identidad
                            </button>
                        </div>
                    </template>

                    <template x-if="veriffStatus === 'verifying'">
                        <div>
                            <div class="w-20 h-20 mx-auto rounded-full bg-blue-50 flex items-center justify-center mb-4">
                                <svg class="animate-spin w-10 h-10 text-blue-500" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            </div>
                            <p class="text-lg font-extrabold text-slate-800 mb-1">Verificando identidad...</p>
                            <p class="text-sm text-slate-500">Esto puede tomar unos segundos.</p>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    {{-- ==================== STEP 3: Summary ==================== --}}
    <div x-show="step === 3" x-transition class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 mb-1">Resumen de la Solicitud</h2>
                    <p class="text-sm text-slate-500">Revisa los datos antes de continuar con la firma del contrato.</p>
                </div>
                <button @click="changeProduct()" class="text-xs font-bold text-platform hover:underline flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Cambiar producto
                </button>
            </div>

            {{-- Back button --}}
            <button @click="goBack()" class="mb-4 text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Paso anterior
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Client data --}}
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-3">Datos del Cliente</p>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Nombre</span><span class="font-semibold text-slate-800">{{ $credit->client_name }} {{ $credit->client_last_name }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Documento</span><span class="font-semibold text-slate-800">{{ $credit->document_type }} {{ $credit->document_number }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Celular</span><span class="font-semibold text-slate-800">{{ $credit->client_phone }}</span></div>
                        @if($credit->client_email)
                        <div class="flex justify-between"><span class="text-slate-500">Email</span><span class="font-semibold text-slate-800">{{ $credit->client_email }}</span></div>
                        @endif
                    </div>
                </div>

                {{-- Financial data --}}
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-3">Datos Financieros</p>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Ingresos mensuales</span><span class="font-semibold text-slate-800">${{ number_format($credit->monthly_income, 0, '.', ',') }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Gastos mensuales</span><span class="font-semibold text-slate-800">${{ number_format($credit->monthly_expenses, 0, '.', ',') }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Origen ingresos</span><span class="font-semibold text-slate-800">{{ ucfirst($credit->income_source) }}</span></div>
                    </div>
                </div>

                {{-- Product --}}
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-3">Producto Seleccionado</p>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Celular</span><span class="font-semibold text-slate-800" x-text="selectedProductName || '{{ addslashes($credit->catalogProduct?->name ?? '-') }}'"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Precio</span><span class="font-semibold text-slate-800" x-text="'$' + Number(financialSummary.device_price || {{ $credit->device_price ?? 0 }}).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Enganche</span><span class="font-semibold text-slate-800" x-text="'$' + Number(financialSummary.down_payment || {{ $credit->down_payment ?? 0 }}).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span></div>
                    </div>
                </div>

                {{-- Credit terms --}}
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-3">Condiciones del Credito</p>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Financiado</span><span class="font-bold text-platform" x-text="'$' + Number(financialSummary.financed_amount || {{ $credit->financed_amount ?? 0 }}).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Plazo</span><span class="font-semibold text-slate-800" x-text="(financialSummary.term_fortnights || {{ $credit->term_fortnights ?? 0 }}) + ' quincenas'"></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Cuota quincenal</span><span class="font-extrabold text-platform" x-text="'$' + Number(financialSummary.biweekly_payment || {{ $credit->biweekly_payment ?? 0 }}).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span></div>
                    </div>
                </div>
            </div>

            {{-- DataCredito + Veriff badges --}}
            <div class="mt-4 flex flex-wrap gap-3">
                @if($credit->datacreditoReport)
                <div class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold
                    {{ $credit->datacreditoReport->score >= 700 ? 'bg-green-100 text-green-800' : ($credit->datacreditoReport->score >= 500 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    DataCredito: {{ $credit->datacreditoReport->score }} ({{ ucfirst(str_replace('_', ' ', $credit->datacreditoReport->risk_level)) }})
                </div>
                @endif
                <template x-if="veriffVerified">
                    <div class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold bg-green-100 text-green-800">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Identidad verificada
                    </div>
                </template>
            </div>

            <button @click="submitStep3()" :disabled="loading"
                    class="w-full mt-6 btn-platform py-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2">
                <template x-if="loading"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg></template>
                Continuar con firma de contrato
            </button>
        </div>
    </div>

    {{-- ==================== STEP 4: Contract Signature ==================== --}}
    <div x-show="step === 4" x-transition class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="text-lg font-extrabold text-slate-900 mb-1">Firma Electronica del Contrato</h2>
            <p class="text-sm text-slate-500 mb-4">El cliente debe firmar el contrato con un codigo enviado por WhatsApp.</p>

            {{-- Back button --}}
            <button @click="goBack()" class="mb-4 text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Paso anterior
            </button>

            <div class="max-w-md mx-auto">
                {{-- Already signed --}}
                <template x-if="contractSigned">
                    <div class="text-center py-6">
                        <div class="w-16 h-16 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="text-lg font-extrabold text-green-700 mb-1">Contrato firmado</p>
                        <p class="text-sm text-slate-500 mb-6">El contrato ha sido firmado electronicamente.</p>
                        <button @click="step = 5" class="btn-platform py-3 px-8 rounded-xl text-sm font-bold transition">
                            Continuar con IMEI
                        </button>
                    </div>
                </template>

                {{-- Not signed yet --}}
                <template x-if="!contractSigned">
                    <div class="space-y-4">
                        {{-- Contract summary --}}
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-3">Resumen del Contrato</p>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between"><span class="text-slate-500">Cliente</span><span class="font-semibold text-slate-800">{{ $credit->client_name }} {{ $credit->client_last_name }}</span></div>
                                <div class="flex justify-between"><span class="text-slate-500">Documento</span><span class="font-semibold text-slate-800">{{ $credit->document_type }} {{ $credit->document_number }}</span></div>
                                <div class="flex justify-between"><span class="text-slate-500">Celular</span><span class="font-semibold text-slate-800" x-text="selectedProductName || '{{ addslashes($credit->catalogProduct?->name ?? '-') }}'"></span></div>
                                <div class="flex justify-between"><span class="text-slate-500">Monto financiado</span><span class="font-bold text-platform" x-text="'$' + Number(financialSummary.financed_amount || {{ $credit->financed_amount ?? 0 }}).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span></div>
                                <div class="flex justify-between"><span class="text-slate-500">Cuota quincenal</span><span class="font-bold text-platform" x-text="'$' + Number(financialSummary.biweekly_payment || {{ $credit->biweekly_payment ?? 0 }}).toLocaleString('es-CO', {minimumFractionDigits: 0})"></span></div>
                                <div class="flex justify-between"><span class="text-slate-500">Plazo</span><span class="font-semibold text-slate-800" x-text="(financialSummary.term_fortnights || {{ $credit->term_fortnights ?? 0 }}) + ' quincenas'"></span></div>
                            </div>
                        </div>

                        {{-- Send OTP button --}}
                        <template x-if="!contractOtpSent">
                            <div class="text-center">
                                <p class="text-sm text-slate-600 mb-3">Se enviara un codigo de 6 digitos al WhatsApp del cliente:</p>
                                <p class="font-bold text-slate-800 mb-4">{{ $credit->client_phone }}</p>
                                <button @click="sendContractOtp()" :disabled="loading"
                                        class="btn-platform py-3 px-8 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 mx-auto">
                                    <template x-if="loading"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg></template>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    Enviar codigo de firma
                                </button>
                            </div>
                        </template>

                        {{-- OTP verification --}}
                        <template x-if="contractOtpSent">
                            <div class="space-y-4">
                                <div class="bg-green-50 rounded-xl p-3 border border-green-100 text-center">
                                    <p class="text-sm font-bold text-green-700">Codigo enviado por WhatsApp</p>
                                    <p class="text-xs text-green-600">Pide al cliente que te comparta el codigo recibido.</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Codigo de firma</label>
                                    <input type="text" x-model="contractOtpCode" maxlength="6" placeholder="000000"
                                           @input="contractOtpCode = contractOtpCode.replace(/\D/g, '').substring(0, 6)"
                                           class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-mono font-bold text-slate-800 tracking-widest text-center focus:outline-none focus:ring-2 focus:border-transparent transition"
                                           style="font-size: 1.5rem; letter-spacing: 0.25em;">
                                </div>

                                <button @click="verifyContractOtp()" :disabled="loading || contractOtpCode.length !== 6"
                                        class="w-full btn-platform py-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2">
                                    <template x-if="loading"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg></template>
                                    Firmar contrato
                                </button>

                                <button @click="sendContractOtp()" :disabled="loading" class="w-full text-sm text-slate-500 hover:text-slate-700 py-2">
                                    Reenviar codigo
                                </button>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- ==================== STEP 5: IMEI ==================== --}}
    <div x-show="step === 5" x-transition class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="text-lg font-extrabold text-slate-900 mb-1">IMEI del Dispositivo</h2>
            <p class="text-sm text-slate-500 mb-4">Ingresa el IMEI del celular que se le entregara al cliente.</p>

            {{-- Back button --}}
            <button @click="goBack()" class="mb-4 text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Paso anterior
            </button>

            <div class="max-w-md mx-auto">
                <div class="mb-4">
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Numero IMEI</label>
                    <input type="text" x-model="imei" maxlength="15" placeholder="Ej: 356938035643809"
                           @input="imei = imei.replace(/\D/g, '').substring(0, 15)"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-mono font-bold text-slate-800 tracking-widest text-center focus:outline-none focus:ring-2 focus:border-transparent transition"
                           style="font-size: 1.25rem; letter-spacing: 0.15em;">
                    <p class="text-xs text-slate-400 mt-1.5 text-center">
                        <span x-text="imei.length"></span>/15 digitos
                        <span x-show="imei.length === 15" class="text-green-600 font-bold ml-1">Completo</span>
                    </p>
                </div>

                <div class="bg-blue-50 rounded-xl p-4 border border-blue-100 mb-6">
                    <p class="text-xs font-bold text-blue-800 mb-1">Como encontrar el IMEI?</p>
                    <p class="text-xs text-blue-600">Marca *#06# desde el celular, o encuentralo en Ajustes > Acerca del telefono > IMEI.</p>
                </div>

                <button @click="submitImei()" :disabled="loading || imei.length !== 15"
                        class="w-full btn-platform py-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2">
                    <template x-if="loading"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg></template>
                    Continuar con enrolamiento
                </button>
            </div>
        </div>
    </div>

    {{-- ==================== STEP 6: Enrollment Instructions + Enroll ==================== --}}
    <div x-show="step === 6" x-transition class="space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="text-lg font-extrabold text-slate-900 mb-1">Enrolamiento del Dispositivo</h2>
            <p class="text-sm text-slate-500 mb-4">Sigue las instrucciones para enrolar el dispositivo en la plataforma de seguridad.</p>

            {{-- Back button --}}
            <button @click="goBack()" class="mb-4 text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Paso anterior (cambiar IMEI)
            </button>

            {{-- IMEI display --}}
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500">IMEI del dispositivo</p>
                        <p class="font-mono font-bold text-slate-800 text-lg tracking-wider" x-text="imei"></p>
                    </div>
                    <button @click="step = 5" class="text-xs font-bold text-platform hover:underline">Cambiar IMEI</button>
                </div>
            </div>

            {{-- Enrollment instructions from brand --}}
            <template x-if="enrollmentInstructions || enrollmentImage">
                <div class="bg-amber-50 rounded-xl p-5 border border-amber-200 mb-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="flex-1">
                            <p class="text-sm font-extrabold text-amber-800 mb-2">
                                Instrucciones de enrolamiento
                                <span x-show="selectedBrandName" class="font-normal">— <span x-text="selectedBrandName"></span></span>
                            </p>
                            <template x-if="enrollmentInstructions">
                                <div class="text-sm text-amber-700 whitespace-pre-line mb-3" x-text="enrollmentInstructions"></div>
                            </template>
                            <template x-if="enrollmentImage">
                                <div class="mt-3">
                                    <img :src="enrollmentImage" alt="QR / Imagen de enrolamiento" class="max-w-xs mx-auto rounded-lg border border-amber-200 shadow-sm">
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>

            <template x-if="!enrollmentInstructions && !enrollmentImage">
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-100 mb-6">
                    <p class="text-sm text-blue-700">Siga las instrucciones del asesor para completar el enrolamiento del dispositivo.</p>
                </div>
            </template>

            {{-- Enrolled state --}}
            <template x-if="enrolled">
                <div class="text-center py-4">
                    <div class="w-16 h-16 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-sm font-extrabold text-green-700 mb-1">Dispositivo enrolado correctamente</p>
                    <p class="text-xs text-slate-500 mb-1">IMEI: <span class="font-mono font-bold" x-text="imei"></span></p>
                    <p class="text-xs text-slate-500 mb-4" x-show="deviceId">Device ID: <span class="font-mono font-bold" x-text="deviceId"></span></p>

                    <button @click="submitFinalization()"
                            class="btn-platform py-3 px-8 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 mx-auto">
                        <template x-if="loading"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg></template>
                        Finalizar credito
                    </button>
                </div>
            </template>

            {{-- Enroll button --}}
            <template x-if="!enrolled">
                <button @click="submitEnrollment()" :disabled="loading"
                        class="w-full btn-platform py-3 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2">
                    <template x-if="loading"><svg class="animate-spin h-4 w-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg></template>
                    Enrolar dispositivo
                </button>
            </template>
        </div>
    </div>

    {{-- ==================== STEP 7: Finalization ==================== --}}
    <div x-show="step === 7" x-transition class="space-y-6">
        {{-- Loading state --}}
        <template x-if="!contractNumber && loading">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center">
                <svg class="animate-spin w-12 h-12 text-platform mx-auto mb-4" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                <p class="text-lg font-extrabold text-slate-800">Generando contrato...</p>
                <p class="text-sm text-slate-500">Creando el credito y generando credenciales del cliente.</p>
            </div>
        </template>

        {{-- Success state --}}
        <template x-if="contractNumber">
            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center">
                    <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-1">Credito Aprobado</h2>
                    <p class="text-sm text-slate-500 mb-6">El contrato ha sido generado exitosamente.</p>

                    <div class="bg-platform rounded-2xl p-6 text-white mb-6">
                        <p class="text-xs opacity-80 uppercase tracking-wider font-bold mb-1">Numero de Contrato</p>
                        <p class="text-2xl font-extrabold font-mono tracking-wider" x-text="contractNumber"></p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1">Credenciales del Cliente</h3>
                    <p class="text-xs text-slate-500 mb-4">Estas credenciales se usaran para acceder a la app del cliente. Compartalas de forma segura.</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-xs text-slate-500 mb-1">Usuario</p>
                            <div class="flex items-center gap-2">
                                <p class="text-lg font-mono font-extrabold text-slate-800" x-text="clientCredentials.username"></p>
                                <button @click="copyToClipboard(clientCredentials.username)" class="text-platform hover:opacity-70">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                </button>
                            </div>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                            <p class="text-xs text-slate-500 mb-1">Contrasena</p>
                            <div class="flex items-center gap-2">
                                <p class="text-lg font-mono font-extrabold text-slate-800" x-text="clientCredentials.password"></p>
                                <button @click="copyToClipboard(clientCredentials.password)" class="text-platform hover:opacity-70">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('credits.show', $credit) }}" class="flex-1 btn-platform py-3 rounded-xl text-sm font-bold transition text-center">
                        Ver detalle del credito
                    </a>
                    <a href="{{ route('credits.index') }}" class="flex-1 py-3 rounded-xl text-sm font-bold transition text-center border-2 border-slate-200 text-slate-700 hover:bg-slate-50">
                        Ir a solicitudes
                    </a>
                </div>
            </div>
        </template>
    </div>

</div>

<script>
function continuationWizard() {
    return {
        step: {{ $credit->continuation_step >= 1 ? min($credit->continuation_step + 1, 7) : 1 }},
        loading: false,
        error: '',
        creditId: {{ $credit->id }},
        token: '{{ csrf_token() }}',

        stepLabels: ['Producto', 'Identidad', 'Resumen', 'Contrato', 'IMEI', 'Enrolar', 'Listo'],

        // Step 1 - products
        allProducts: [
            @foreach($products as $product)
            {
                id: {{ $product->id }},
                name: '{{ addslashes($product->name) }}',
                model: '{{ addslashes($product->model ?? $product->code ?? '') }}',
                code: '{{ addslashes($product->code ?? '') }}',
                brand_name: '{{ addslashes($product->brand?->name ?? '') }}',
                brand_id: {{ $product->brand_id ?? 'null' }},
                enrollment_instructions: `{{ addslashes($product->brand?->enrollment_instructions ?? '') }}`,
                enrollment_image: '{{ $product->brand?->enrollment_image ? Storage::url($product->brand->enrollment_image) : '' }}',
                category: '{{ addslashes($product->category?->name ?? '') }}',
                security: '{{ $product->security_level }}',
                price: {{ $product->sale_price ?? 0 }},
            },
            @endforeach
        ],
        productSearch: '',
        brandFilter: '',

        get brands() {
            const b = [...new Set(this.allProducts.map(p => p.brand_name).filter(b => b))];
            return b.sort();
        },

        get filteredProducts() {
            let list = this.allProducts;
            if (this.brandFilter) {
                list = list.filter(p => p.brand_name === this.brandFilter);
            }
            if (this.productSearch.trim()) {
                const q = this.productSearch.toLowerCase().trim();
                list = list.filter(p =>
                    p.name.toLowerCase().includes(q) ||
                    p.model.toLowerCase().includes(q) ||
                    p.code.toLowerCase().includes(q) ||
                    p.brand_name.toLowerCase().includes(q)
                );
            }
            return list;
        },

        selectedProductId: {{ $credit->catalog_product_id ?? 'null' }},
        selectedProductName: '{{ addslashes($credit->catalogProduct?->name ?? '') }}',
        selectedBrandName: '{{ addslashes($credit->catalogProduct?->brand?->name ?? '') }}',
        enrollmentInstructions: `{{ addslashes($credit->catalogProduct?->brand?->enrollment_instructions ?? '') }}`,
        enrollmentImage: '{{ $credit->catalogProduct?->brand?->enrollment_image ? Storage::url($credit->catalogProduct->brand->enrollment_image) : '' }}',
        termFortnights: {{ $credit->term_fortnights && $credit->term_fortnights <= 12 ? $credit->term_fortnights : 6 }},
        customDownPayment: {{ $credit->down_payment > 0 ? $credit->down_payment : 0 }},
        financialSummary: {
            @if($credit->device_price > 0)
            device_price: {{ $credit->device_price }},
            down_payment: {{ $credit->down_payment }},
            down_payment_min: {{ $credit->down_payment_min ?? $credit->down_payment }},
            down_payment_max: {{ (int) floor($credit->device_price * 0.5 / 1000) * 1000 }},
            down_payment_percent: 0,
            financed_amount: {{ $credit->financed_amount }},
            term_fortnights: {{ $credit->term_fortnights }},
            biweekly_payment: {{ $credit->biweekly_payment }},
            interest_rate: {{ $credit->interest_rate }},
            @endif
        },

        // Step 2
        veriffVerified: {{ $credit->isVeriffVerified() ? 'true' : 'false' }},
        veriffStatus: '{{ $credit->isVeriffVerified() ? 'verified' : 'idle' }}',

        // Step 4 - Contract
        contractSigned: {{ $credit->contract_signed_at ? 'true' : 'false' }},
        contractOtpSent: false,
        contractOtpCode: '',

        // Step 5-6 - IMEI & Enrollment
        imei: '{{ $credit->device_imei ?? '' }}',
        enrolled: {{ $credit->isDeviceEnrolled() ? 'true' : 'false' }},
        deviceId: '',

        // Step 7
        contractNumber: '{{ $credit->contract_number ?? '' }}',
        clientCredentials: {},

        goBack() {
            if (this.step > 1) {
                this.error = '';
                this.step--;
            }
        },

        selectProduct(product) {
            this.selectedProductId = product.id;
            this.selectedProductName = product.name;
            this.selectedBrandName = product.brand_name || '';
            this.enrollmentInstructions = product.enrollment_instructions || '';
            this.enrollmentImage = product.enrollment_image || '';
            this.calculateTerms();
        },

        selectTerm(fortnights) {
            this.termFortnights = fortnights;
            if (this.selectedProductId) {
                this.calculateTerms();
            }
        },

        async recalculateWithDownPayment() {
            if (!this.selectedProductId || !this.financialSummary.down_payment_min) return;
            this.customDownPayment = Math.round(this.customDownPayment / 1000) * 1000;
            if (this.customDownPayment < this.financialSummary.down_payment_min) return;
            const max = this.financialSummary.down_payment_max || this.financialSummary.device_price * 0.5;
            if (this.customDownPayment > max) return;
            this.calculateTerms();
        },

        async calculateTerms() {
            if (!this.selectedProductId) return;
            try {
                const result = await this.apiPost(`/credits/${this.creditId}/continue/calculate`, {
                    catalog_product_id: this.selectedProductId,
                    term_fortnights: this.termFortnights,
                    down_payment: this.customDownPayment || 0,
                });
                if (result.success) {
                    this.financialSummary = result;
                    this.customDownPayment = result.down_payment;
                }
            } catch (e) {
                this.error = e.message;
            }
        },

        async submitStep1() {
            this.loading = true;
            this.error = '';
            try {
                const result = await this.apiPost(`/credits/${this.creditId}/continue/step`, {
                    step: 1,
                    catalog_product_id: this.selectedProductId,
                    term_fortnights: this.termFortnights,
                    down_payment: this.customDownPayment,
                });
                if (result.success) {
                    this.step = 2;
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        async startVeriff() {
            this.loading = true;
            this.error = '';
            this.veriffStatus = 'verifying';
            try {
                const result = await this.apiPost(`/credits/${this.creditId}/continue/step`, {
                    step: 2,
                });

                if (result.already_verified) {
                    this.veriffVerified = true;
                    this.step = 3;
                    return;
                }

                if (result.simulated) {
                    setTimeout(async () => {
                        try {
                            const approval = await this.apiPost(`/credits/${this.creditId}/continue/simulate-veriff`, {});
                            if (approval.success) {
                                this.veriffVerified = true;
                                this.veriffStatus = 'verified';
                                this.step = 3;
                            }
                        } catch (e) {
                            this.error = e.message;
                            this.veriffStatus = 'idle';
                        }
                    }, 3000);
                } else if (result.veriff_url) {
                    window.open(result.veriff_url, '_blank');
                    this.pollVeriffStatus();
                }
            } catch (e) {
                this.error = e.message;
                this.veriffStatus = 'idle';
            } finally {
                this.loading = false;
            }
        },

        async pollVeriffStatus() {
            const poll = setInterval(async () => {
                try {
                    const resp = await fetch(`/credits/${this.creditId}/continue/veriff-status`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    const result = await resp.json();
                    if (result.verified) {
                        clearInterval(poll);
                        this.veriffVerified = true;
                        this.veriffStatus = 'verified';
                        this.step = 3;
                    }
                } catch (e) {}
            }, 5000);
        },

        changeProduct() {
            this.step = 1;
        },

        async submitStep3() {
            this.loading = true;
            this.error = '';
            try {
                const result = await this.apiPost(`/credits/${this.creditId}/continue/step`, {
                    step: 3,
                });
                if (result.success) {
                    this.step = 4;
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        // Step 4 - Contract
        async sendContractOtp() {
            this.loading = true;
            this.error = '';
            try {
                const result = await this.apiPost(`/credits/${this.creditId}/continue/send-contract-otp`, {});
                if (result.success) {
                    this.contractOtpSent = true;
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        async verifyContractOtp() {
            this.loading = true;
            this.error = '';
            try {
                const result = await this.apiPost(`/credits/${this.creditId}/continue/verify-contract-otp`, {
                    code: this.contractOtpCode,
                });
                if (result.success) {
                    this.contractSigned = true;
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        // Step 5 - IMEI
        async submitImei() {
            this.loading = true;
            this.error = '';
            try {
                const result = await this.apiPost(`/credits/${this.creditId}/continue/step`, {
                    step: 5,
                    imei: this.imei,
                });
                if (result.success) {
                    this.step = 6;
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        // Step 6 - Enrollment
        async submitEnrollment() {
            this.loading = true;
            this.error = '';
            try {
                const result = await this.apiPost(`/credits/${this.creditId}/continue/step`, {
                    step: 6,
                });
                if (result.success) {
                    this.enrolled = true;
                    this.deviceId = result.device_id;
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        // Step 7 - Finalization
        async submitFinalization() {
            this.loading = true;
            this.error = '';
            this.step = 7;
            try {
                const result = await this.apiPost(`/credits/${this.creditId}/continue/step`, {
                    step: 7,
                });
                if (result.success) {
                    this.contractNumber = result.contract_number;
                    this.clientCredentials = result.client_credentials;
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        copyToClipboard(text) {
            navigator.clipboard.writeText(text);
        },

        async apiPost(url, data) {
            const resp = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.token,
                },
                body: JSON.stringify(data),
            });
            const result = await resp.json();
            if (!resp.ok || result.success === false) {
                throw new Error(result.error || result.message || 'Error en el servidor.');
            }
            return result;
        },
    };
}
</script>
@endsection
