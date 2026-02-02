<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $platformName ?? 'DEKREDIT' }} - Solicitud de Credito</title>

    @if($platformIcon ?? null)
        <link rel="icon" href="{{ Storage::url($platformIcon) }}">
    @else
        <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='16' fill='{{ urlencode($platformColor ?? '#064E3B') }}'/><rect x='18' y='15' width='12' height='45' rx='3' fill='white'/><path d='M34 40L49 60H65L45 35Z' fill='white'/><path d='M34 33L53 15H69L45 30Z' fill='{{ urlencode($platformAccent ?? '#22C55E') }}'/></svg>" type="image/svg+xml">
    @endif

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Manrope', sans-serif; }
        :root {
            --platform-color: {{ $platformColor ?? '#064E3B' }};
            --platform-accent: {{ $platformAccent ?? '#22C55E' }};
            --platform-text: {{ $platformText ?? '#0F172A' }};
        }
        .bg-platform { background-color: var(--platform-color); }
        .bg-platform-hover:hover { background-color: color-mix(in srgb, var(--platform-color) 85%, white); }
        .bg-platform-accent { background-color: var(--platform-accent); }
        .text-platform { color: var(--platform-color); }
        .text-platform-accent { color: var(--platform-accent); }
        .text-platform-text { color: var(--platform-text); }
        .border-platform { border-color: var(--platform-color); }

        .btn-platform {
            background-color: var(--platform-color);
            color: white;
            transition: all 0.2s;
        }
        .btn-platform:hover {
            background-color: color-mix(in srgb, var(--platform-color) 85%, white);
        }
        .btn-platform:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .otp-input {
            width: 3rem;
            height: 3.5rem;
            text-align: center;
            font-size: 1.25rem;
            font-weight: 700;
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            outline: none;
            transition: border-color 0.2s;
        }
        .otp-input:focus {
            border-color: var(--platform-color);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--platform-color) 15%, transparent);
        }

        .spin {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 antialiased">

<div x-data="creditForm()" class="min-h-screen flex flex-col">

    {{-- ========== PROGRESS BAR ========== --}}
    <div class="bg-white border-b border-slate-100 shadow-sm sticky top-0 z-50">
        <div class="max-w-2xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <template x-for="(label, i) in ['Identificacion', 'Verificacion', 'Referencias', 'Datos', 'Resultado']" :key="i">
                    <div class="flex items-center" :class="i < 4 ? 'flex-1' : ''">
                        {{-- Step circle --}}
                        <div class="flex flex-col items-center">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300"
                                 :class="{
                                     'bg-platform text-white shadow-md': step === (i + 1),
                                     'text-white shadow-sm': step > (i + 1),
                                     'bg-slate-200 text-slate-500': step < (i + 1)
                                 }"
                                 :style="step > (i + 1) ? 'background-color: var(--platform-accent)' : (step === (i + 1) ? 'background-color: var(--platform-color)' : '')">
                                <template x-if="step > (i + 1)">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </template>
                                <template x-if="step <= (i + 1)">
                                    <span x-text="i + 1"></span>
                                </template>
                            </div>
                            <span class="text-[10px] font-bold mt-1 hidden sm:block"
                                  :class="step >= (i + 1) ? 'text-platform' : 'text-slate-400'"
                                  x-text="label"></span>
                        </div>
                        {{-- Connector line --}}
                        <template x-if="i < 4">
                            <div class="flex-1 h-1 mx-2 rounded-full transition-all duration-300"
                                 :class="step > (i + 1) ? '' : 'bg-slate-200'"
                                 :style="step > (i + 1) ? 'background-color: var(--platform-accent)' : ''"></div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- ========== MAIN CONTENT ========== --}}
    <div class="flex-1 flex flex-col items-center px-4 py-8">

        {{-- Logo --}}
        <div class="mb-8 text-center">
            @if($platformLogoDark ?? null)
                <img src="{{ Storage::url($platformLogoDark) }}" alt="{{ $platformName ?? 'Logo' }}" class="h-10 mx-auto object-contain">
            @else
                <svg class="mx-auto" width="160" height="38" viewBox="0 0 350 80" fill="none">
                    <g transform="translate(0, 10)">
                        <rect x="0" y="0" width="16" height="60" rx="4" fill="{{ $platformColor ?? '#064E3B' }}"/>
                        <path d="M22 34L42 60H64L38 30L22 34Z" fill="{{ $platformColor ?? '#064E3B' }}"/>
                        <path d="M22 26L48 0H70L38 22L22 26Z" fill="{{ $platformAccent ?? '#22C55E' }}"/>
                    </g>
                    <text x="85" y="55" font-family="'Manrope', sans-serif" font-weight="800" font-size="42" letter-spacing="-1" fill="{{ $platformText ?? '#0F172A' }}">{{ strtoupper($platformName ?? 'DEKREDIT') }}</text>
                </svg>
            @endif
        </div>

        {{-- Error alert --}}
        <template x-if="error">
            <div class="w-full max-w-2xl mb-4 fade-in">
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-semibold flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span x-text="error"></span>
                    <button @click="error = ''" class="ml-auto text-red-400 hover:text-red-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </template>

        {{-- ==================== STEP 1: IDENTIFICACION ==================== --}}
        <template x-if="step === 1">
            <div class="w-full max-w-2xl fade-in">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
                    <div class="text-center mb-6">
                        <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-3" style="background-color: color-mix(in srgb, var(--platform-color) 10%, white);">
                            <svg class="w-7 h-7 text-platform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        </div>
                        <h2 class="text-xl font-extrabold text-slate-900">Identificacion</h2>
                        <p class="text-sm text-slate-500 mt-1">Ingresa tus datos de identificacion para comenzar</p>
                    </div>

                    {{-- Document Type --}}
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Tipo de documento</label>
                        <select x-model="documentType"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:border-transparent transition"
                                :style="'focus:ring-color: var(--platform-color)'">
                            <option value="">Seleccionar...</option>
                            <option value="CC">Cedula de Ciudadania</option>
                            <option value="CE">Cedula de Extranjeria</option>
                        </select>
                    </div>

                    {{-- Document Number --}}
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Numero de documento</label>
                        <input type="text" x-model="documentNumber"
                               inputmode="numeric"
                               maxlength="20"
                               @input="documentNumber = documentNumber.replace(/[^0-9]/g, '')"
                               placeholder="Ej: 1234567890"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                    </div>

                    {{-- Terms checkbox --}}
                    <div class="mb-3">
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" x-model="termsAccepted" class="mt-0.5 w-5 h-5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span class="text-sm text-slate-600">
                                Acepto los
                                <button type="button" @click="showTermsModal = true" class="font-bold underline text-platform hover:opacity-80">terminos y condiciones</button>
                            </span>
                        </label>
                    </div>

                    {{-- Data auth checkbox --}}
                    <div class="mb-6">
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" x-model="dataAuthAccepted" class="mt-0.5 w-5 h-5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span class="text-sm text-slate-600">
                                Autorizo la
                                <button type="button" @click="showDataAuthModal = true" class="font-bold underline text-platform hover:opacity-80">consulta en centrales de riesgo</button>
                                (Ley 1581/2012)
                            </span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button @click="submitStep1()"
                            :disabled="!canContinueStep1() || loading"
                            class="w-full py-3.5 rounded-xl text-sm font-bold btn-platform flex items-center justify-center gap-2">
                        <template x-if="loading">
                            <svg class="w-5 h-5 spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        </template>
                        <span x-text="loading ? 'Procesando...' : 'Continuar'"></span>
                    </button>
                </div>
            </div>
        </template>

        {{-- ==================== STEP 2: VERIFICACION ==================== --}}
        <template x-if="step === 2">
            <div class="w-full max-w-2xl fade-in">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
                    <div class="text-center mb-6">
                        <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-3" style="background-color: color-mix(in srgb, var(--platform-color) 10%, white);">
                            <svg class="w-7 h-7 text-platform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <h2 class="text-xl font-extrabold text-slate-900">Verificacion</h2>
                        <p class="text-sm text-slate-500 mt-1">Verifica tu numero de celular con un codigo OTP</p>
                    </div>

                    {{-- Phone input --}}
                    <template x-if="!otpVerified && !datacredito">
                        <div>
                            <div class="mb-4">
                                <label class="block text-sm font-bold text-slate-700 mb-1.5">Numero de celular</label>
                                <div class="flex items-center gap-2">
                                    <span class="px-3 py-3 rounded-xl bg-slate-100 text-sm font-bold text-slate-600 border border-slate-200">+57</span>
                                    <input type="text" x-model="clientPhone"
                                           inputmode="numeric"
                                           maxlength="10"
                                           @input="clientPhone = clientPhone.replace(/[^0-9]/g, '')"
                                           placeholder="3001234567"
                                           :disabled="otpSent"
                                           class="flex-1 px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition disabled:opacity-50">
                                </div>
                            </div>

                            {{-- Send OTP button --}}
                            <template x-if="!otpSent">
                                <button @click="sendOtp()"
                                        :disabled="clientPhone.length < 10 || loading"
                                        class="w-full py-3.5 rounded-xl text-sm font-bold btn-platform flex items-center justify-center gap-2 mb-4">
                                    <template x-if="loading">
                                        <svg class="w-5 h-5 spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                    </template>
                                    <span x-text="loading ? 'Enviando...' : 'Enviar codigo'"></span>
                                </button>
                            </template>

                            {{-- OTP input --}}
                            <template x-if="otpSent">
                                <div>
                                    <div class="mb-4">
                                        <label class="block text-sm font-bold text-slate-700 mb-3 text-center">Ingresa el codigo de 6 digitos</label>
                                        <div class="flex justify-center gap-2" x-ref="otpContainer">
                                            <template x-for="(digit, idx) in 6" :key="idx">
                                                <input type="text"
                                                       inputmode="numeric"
                                                       maxlength="1"
                                                       class="otp-input"
                                                       :data-otp-index="idx"
                                                       @input="handleOtpInput($event, idx)"
                                                       @keydown.backspace="handleOtpBackspace($event, idx)"
                                                       @paste="handleOtpPaste($event)">
                                            </template>
                                        </div>
                                    </div>

                                    {{-- Countdown --}}
                                    <div class="text-center mb-4">
                                        <template x-if="otpCountdown > 0">
                                            <p class="text-sm text-slate-500">Reenviar codigo en <span class="font-bold text-platform" x-text="otpCountdown + 's'"></span></p>
                                        </template>
                                        <template x-if="otpCountdown === 0">
                                            <button @click="sendOtp()" class="text-sm font-bold text-platform hover:opacity-80">Reenviar codigo</button>
                                        </template>
                                    </div>

                                    {{-- Verify button --}}
                                    <button @click="verifyOtp()"
                                            :disabled="otpCode.length < 6 || loading"
                                            class="w-full py-3.5 rounded-xl text-sm font-bold btn-platform flex items-center justify-center gap-2">
                                        <template x-if="loading">
                                            <svg class="w-5 h-5 spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                        </template>
                                        <span x-text="loading ? 'Verificando...' : 'Verificar codigo'"></span>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>

                    {{-- Loading datacredito --}}
                    <template x-if="otpVerified && !datacredito && !datacreditoBlocked">
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 mx-auto mb-4 text-platform spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            <p class="text-sm font-bold text-slate-700">Consultando centrales de riesgo...</p>
                            <p class="text-xs text-slate-400 mt-1">Esto puede tomar unos segundos</p>
                        </div>
                    </template>

                    {{-- DataCredito result --}}
                    <template x-if="datacredito">
                        <div class="fade-in">
                            <div class="rounded-xl border p-6 mb-4"
                                 :class="{
                                     'border-green-200 bg-green-50': datacredito.score >= 700,
                                     'border-yellow-200 bg-yellow-50': datacredito.score >= 500 && datacredito.score < 700,
                                     'border-red-200 bg-red-50': datacredito.score < 500
                                 }">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-bold text-slate-600">Puntaje de credito</span>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold"
                                          :class="{
                                              'bg-green-100 text-green-700': datacredito.score >= 700,
                                              'bg-yellow-100 text-yellow-700': datacredito.score >= 500 && datacredito.score < 700,
                                              'bg-red-100 text-red-700': datacredito.score < 500
                                          }"
                                          x-text="datacredito.risk_level || 'N/A'"></span>
                                </div>
                                <div class="text-4xl font-extrabold mb-1"
                                     :class="{
                                         'text-green-600': datacredito.score >= 700,
                                         'text-yellow-600': datacredito.score >= 500 && datacredito.score < 700,
                                         'text-red-600': datacredito.score < 500
                                     }"
                                     x-text="datacredito.score"></div>
                                <div class="w-full bg-slate-200 rounded-full h-2 mt-3">
                                    <div class="h-2 rounded-full transition-all duration-500"
                                         :class="{
                                             'bg-green-500': datacredito.score >= 700,
                                             'bg-yellow-500': datacredito.score >= 500 && datacredito.score < 700,
                                             'bg-red-500': datacredito.score < 500
                                         }"
                                         :style="'width: ' + Math.min(100, (datacredito.score / 1000) * 100) + '%'"></div>
                                </div>
                            </div>

                            {{-- Blocked --}}
                            <template x-if="datacreditoBlocked">
                                <div class="text-center py-4">
                                    <div class="w-16 h-16 mx-auto rounded-full bg-red-100 flex items-center justify-center mb-3">
                                        <svg class="w-8 h-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    </div>
                                    <h3 class="text-lg font-extrabold text-red-700 mb-1">Solicitud no viable</h3>
                                    <p class="text-sm text-slate-500">Lo sentimos, tu historial crediticio no permite continuar con la solicitud en este momento.</p>
                                </div>
                            </template>

                            {{-- Continue --}}
                            <template x-if="!datacreditoBlocked">
                                <button @click="step = 3"
                                        class="w-full py-3.5 rounded-xl text-sm font-bold btn-platform flex items-center justify-center gap-2">
                                    <span>Continuar</span>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        {{-- ==================== STEP 3: REFERENCIAS ==================== --}}
        <template x-if="step === 3">
            <div class="w-full max-w-2xl fade-in">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
                    <div class="text-center mb-6">
                        <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-3" style="background-color: color-mix(in srgb, var(--platform-color) 10%, white);">
                            <svg class="w-7 h-7 text-platform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h2 class="text-xl font-extrabold text-slate-900">Referencias Personales</h2>
                        <p class="text-sm text-slate-500 mt-1">Necesitamos 2 referencias personales para continuar</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <template x-for="(ref, idx) in references" :key="idx">
                            <div class="border border-slate-200 rounded-xl p-4">
                                <h3 class="text-sm font-extrabold text-slate-700 mb-3" x-text="'Referencia ' + (idx + 1)"></h3>

                                {{-- Name --}}
                                <div class="mb-3">
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Nombre completo</label>
                                    <input type="text" x-model="ref.full_name"
                                           placeholder="Nombre y apellido"
                                           class="w-full px-3 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                                </div>

                                {{-- Phone + WhatsApp check --}}
                                <div class="mb-3">
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Telefono</label>
                                    <div class="flex items-center gap-2">
                                        <input type="text" x-model="ref.phone"
                                               inputmode="numeric"
                                               maxlength="10"
                                               @input="ref.phone = ref.phone.replace(/[^0-9]/g, ''); ref.has_whatsapp = null"
                                               placeholder="3001234567"
                                               class="flex-1 px-3 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                                        <button @click="checkWhatsApp(idx)"
                                                :disabled="ref.phone.length < 10 || ref.checking"
                                                class="px-3 py-2.5 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 transition disabled:opacity-50"
                                                title="Verificar WhatsApp">
                                            <template x-if="ref.checking">
                                                <svg class="w-5 h-5 text-slate-400 spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                            </template>
                                            <template x-if="!ref.checking && ref.has_whatsapp === null">
                                                <svg class="w-5 h-5 text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                            </template>
                                            <template x-if="!ref.checking && ref.has_whatsapp === true">
                                                <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            </template>
                                            <template x-if="!ref.checking && ref.has_whatsapp === false">
                                                <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </template>
                                        </button>
                                    </div>
                                    <template x-if="ref.has_whatsapp === true">
                                        <p class="text-xs text-green-600 font-semibold mt-1">Tiene WhatsApp</p>
                                    </template>
                                    <template x-if="ref.has_whatsapp === false">
                                        <p class="text-xs text-red-500 font-semibold mt-1">No tiene WhatsApp</p>
                                    </template>
                                </div>

                                {{-- Relationship --}}
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Parentesco</label>
                                    <select x-model="ref.relationship"
                                            class="w-full px-3 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:border-transparent transition">
                                        <option value="">Seleccionar...</option>
                                        <option value="Familiar">Familiar</option>
                                        <option value="Amigo">Amigo</option>
                                        <option value="Compañero de trabajo">Compañero de trabajo</option>
                                        <option value="Vecino">Vecino</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Submit --}}
                    <button @click="submitStep3()"
                            :disabled="!canContinueStep3() || loading"
                            class="w-full py-3.5 rounded-xl text-sm font-bold btn-platform flex items-center justify-center gap-2 mt-6">
                        <template x-if="loading">
                            <svg class="w-5 h-5 spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        </template>
                        <span x-text="loading ? 'Guardando...' : 'Continuar'"></span>
                    </button>
                </div>
            </div>
        </template>

        {{-- ==================== STEP 4: DATOS PERSONALES ==================== --}}
        <template x-if="step === 4">
            <div class="w-full max-w-2xl fade-in">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 md:p-8">
                    <div class="text-center mb-6">
                        <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-3" style="background-color: color-mix(in srgb, var(--platform-color) 10%, white);">
                            <svg class="w-7 h-7 text-platform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h2 class="text-xl font-extrabold text-slate-900">Informacion Personal</h2>
                        <p class="text-sm text-slate-500 mt-1">Completa tus datos personales y financieros</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Nombres --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Nombres</label>
                            <input type="text" x-model="clientName"
                                   placeholder="Juan Carlos"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                        </div>

                        {{-- Apellidos --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Apellidos</label>
                            <input type="text" x-model="clientLastName"
                                   placeholder="Perez Rodriguez"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mt-4">
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Correo electronico</label>
                        <input type="email" x-model="clientEmail"
                               placeholder="juan@email.com"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                    </div>

                    {{-- Direccion --}}
                    <div class="mt-4">
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Direccion</label>
                        <input type="text" x-model="clientAddress"
                               placeholder="Calle 123 # 45-67"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        {{-- Ciudad --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Ciudad</label>
                            <input type="text" x-model="clientCity"
                                   placeholder="Bogota"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                        </div>

                        {{-- Departamento --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Departamento</label>
                            <input type="text" x-model="clientState"
                                   placeholder="Cundinamarca"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                        </div>
                    </div>

                    {{-- Separator --}}
                    <div class="border-t border-slate-100 my-6"></div>
                    <h3 class="text-sm font-extrabold text-slate-700 mb-4">Informacion Financiera</h3>

                    {{-- Origen de ingresos --}}
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Origen de ingresos</label>
                        <select x-model="incomeSource"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:border-transparent transition">
                            <option value="">Seleccionar...</option>
                            <option value="empleado">Empleado</option>
                            <option value="independiente">Independiente</option>
                            <option value="pensionado">Pensionado</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Ingresos mensuales --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Ingresos mensuales</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">$</span>
                                <input type="text" x-model="monthlyIncome"
                                       inputmode="numeric"
                                       @input="monthlyIncome = monthlyIncome.replace(/[^0-9]/g, '')"
                                       placeholder="2000000"
                                       class="w-full pl-8 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                            </div>
                        </div>

                        {{-- Gastos mensuales --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Gastos mensuales</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">$</span>
                                <input type="text" x-model="monthlyExpenses"
                                       inputmode="numeric"
                                       @input="monthlyExpenses = monthlyExpenses.replace(/[^0-9]/g, '')"
                                       placeholder="1200000"
                                       class="w-full pl-8 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:border-transparent transition">
                            </div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <button @click="submitStep4()"
                            :disabled="!canContinueStep4() || loading"
                            class="w-full py-3.5 rounded-xl text-sm font-bold btn-platform flex items-center justify-center gap-2 mt-6">
                        <template x-if="loading">
                            <svg class="w-5 h-5 spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        </template>
                        <span x-text="loading ? 'Enviando solicitud...' : 'Finalizar solicitud'"></span>
                    </button>
                </div>
            </div>
        </template>

        {{-- ==================== STEP 5: RESULTADO ==================== --}}
        <template x-if="step === 5">
            <div class="w-full max-w-2xl fade-in">
                {{-- Loading state --}}
                <template x-if="!decision">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center">
                        <svg class="w-16 h-16 mx-auto mb-4 text-platform spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        <h2 class="text-lg font-extrabold text-slate-900 mb-1">Evaluando solicitud...</h2>
                        <p class="text-sm text-slate-500">Estamos analizando tu informacion, esto tardara unos segundos</p>
                    </div>
                </template>

                {{-- Result --}}
                <template x-if="decision">
                    <div class="fade-in">
                        {{-- PRE-APPROVED --}}
                        <template x-if="decision === 'pre_approved'">
                            <div class="bg-white rounded-2xl shadow-sm border border-green-200 p-8 text-center mb-6">
                                <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-4">
                                    <svg class="w-10 h-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <h2 class="text-2xl font-extrabold text-green-700 mb-2">PRE-APROBADO</h2>
                                <p class="text-sm text-slate-600 max-w-md mx-auto">Felicitaciones! Tu solicitud de credito ha sido pre-aprobada. Un asesor se comunicara contigo para finalizar el proceso.</p>
                            </div>
                        </template>

                        {{-- IN REVIEW --}}
                        <template x-if="decision === 'in_review'">
                            <div class="bg-white rounded-2xl shadow-sm border border-amber-200 p-8 text-center mb-6">
                                <div class="w-20 h-20 mx-auto rounded-full bg-amber-100 flex items-center justify-center mb-4">
                                    <svg class="w-10 h-10 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <h2 class="text-2xl font-extrabold text-amber-700 mb-2">EN REVISION</h2>
                                <p class="text-sm text-slate-600 max-w-md mx-auto">Tu solicitud sera revisada por un asesor. Te notificaremos el resultado lo antes posible.</p>
                            </div>
                        </template>

                        {{-- REJECTED --}}
                        <template x-if="decision === 'rejected'">
                            <div class="bg-white rounded-2xl shadow-sm border border-red-200 p-8 text-center mb-6">
                                <div class="w-20 h-20 mx-auto rounded-full bg-red-100 flex items-center justify-center mb-4">
                                    <svg class="w-10 h-10 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                </div>
                                <h2 class="text-2xl font-extrabold text-red-700 mb-2">RECHAZADO</h2>
                                <p class="text-sm text-slate-600 max-w-md mx-auto">Lo sentimos, tu solicitud no fue aprobada en esta oportunidad. Puedes intentar nuevamente en el futuro.</p>
                            </div>
                        </template>

                        {{-- Detail cards --}}
                        <template x-if="decisionDetails">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                                <template x-if="decisionDetails.score_analysis">
                                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
                                        <div class="flex items-center gap-2 mb-2">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: color-mix(in srgb, var(--platform-color) 10%, white);">
                                                <svg class="w-4 h-4 text-platform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                            </div>
                                            <span class="text-xs font-extrabold text-slate-700">Puntaje Crediticio</span>
                                        </div>
                                        <p class="text-sm text-slate-600" x-text="decisionDetails.score_analysis"></p>
                                    </div>
                                </template>

                                <template x-if="decisionDetails.capacity_analysis">
                                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
                                        <div class="flex items-center gap-2 mb-2">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: color-mix(in srgb, var(--platform-color) 10%, white);">
                                                <svg class="w-4 h-4 text-platform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </div>
                                            <span class="text-xs font-extrabold text-slate-700">Capacidad de Pago</span>
                                        </div>
                                        <p class="text-sm text-slate-600" x-text="decisionDetails.capacity_analysis"></p>
                                    </div>
                                </template>

                                <template x-if="decisionDetails.history_analysis">
                                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
                                        <div class="flex items-center gap-2 mb-2">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: color-mix(in srgb, var(--platform-color) 10%, white);">
                                                <svg class="w-4 h-4 text-platform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            </div>
                                            <span class="text-xs font-extrabold text-slate-700">Historial Crediticio</span>
                                        </div>
                                        <p class="text-sm text-slate-600" x-text="decisionDetails.history_analysis"></p>
                                    </div>
                                </template>

                                <template x-if="decisionDetails.references_analysis">
                                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4">
                                        <div class="flex items-center gap-2 mb-2">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background-color: color-mix(in srgb, var(--platform-color) 10%, white);">
                                                <svg class="w-4 h-4 text-platform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            </div>
                                            <span class="text-xs font-extrabold text-slate-700">Referencias</span>
                                        </div>
                                        <p class="text-sm text-slate-600" x-text="decisionDetails.references_analysis"></p>
                                    </div>
                                </template>
                            </div>
                        </template>

                        {{-- Footer info --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 text-center">
                            <p class="text-sm text-slate-500 mb-1">Folio de solicitud</p>
                            <p class="text-lg font-mono font-extrabold text-slate-800">{{ $credit->folio }}</p>
                            <div class="mt-4">
                                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-bold text-platform hover:opacity-80 transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                    Volver al inicio
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </template>

    </div>

    {{-- ========== FOOTER ========== --}}
    <div class="text-center py-6">
        <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">&copy; {{ date('Y') }} {{ strtoupper($platformName ?? 'DEKREDIT') }}</p>
    </div>

    {{-- ========== TERMS MODAL ========== --}}
    <template x-if="showTermsModal">
        <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 px-4" @click.self="showTermsModal = false">
            <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[80vh] overflow-y-auto p-6 md:p-8 fade-in">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-extrabold text-slate-900">Terminos y Condiciones</h3>
                    <button @click="showTermsModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="text-sm text-slate-600 space-y-3 leading-relaxed">
                    <p>Al aceptar estos terminos y condiciones, usted declara que la informacion proporcionada es veridica y autoriza a <strong>{{ $platformName ?? 'DEKREDIT' }}</strong> a verificar dicha informacion.</p>
                    <p>El solicitante acepta que la evaluacion crediticia se realizara con base en la informacion suministrada y los resultados obtenidos de las consultas a centrales de riesgo.</p>
                    <p>La aprobacion del credito esta sujeta a las politicas internas de la entidad y no constituye una obligacion de otorgamiento.</p>
                    <p>Los datos personales seran tratados conforme a la Ley 1581 de 2012 y su decreto reglamentario 1377 de 2013, asi como la politica de tratamiento de datos de la entidad.</p>
                    <p>El solicitante puede ejercer sus derechos de conocer, actualizar, rectificar y suprimir sus datos personales en cualquier momento.</p>
                </div>
                <button @click="showTermsModal = false" class="w-full mt-6 py-3 rounded-xl text-sm font-bold btn-platform">Entendido</button>
            </div>
        </div>
    </template>

    {{-- ========== DATA AUTH MODAL ========== --}}
    <template x-if="showDataAuthModal">
        <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 px-4" @click.self="showDataAuthModal = false">
            <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[80vh] overflow-y-auto p-6 md:p-8 fade-in">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-extrabold text-slate-900">Autorizacion de Consulta</h3>
                    <button @click="showDataAuthModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="text-sm text-slate-600 space-y-3 leading-relaxed">
                    <p>En cumplimiento de la Ley 1581 de 2012 (Ley de Proteccion de Datos Personales) y la Ley 1266 de 2008 (Habeas Data), autorizo de manera libre, expresa e informada a <strong>{{ $platformName ?? 'DEKREDIT' }}</strong> para:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>Consultar mi informacion personal y financiera en centrales de riesgo (DataCredito, TransUnion CIFIN).</li>
                        <li>Verificar mi historial crediticio y comportamiento de pago.</li>
                        <li>Utilizar los resultados de dicha consulta para la evaluacion de mi solicitud de credito.</li>
                        <li>Reportar a las centrales de riesgo la informacion derivada de la relacion comercial que se establezca.</li>
                    </ul>
                    <p>Esta autorizacion permanecera vigente durante el tiempo que dure la relacion comercial y hasta dos (2) años despues de su terminacion.</p>
                </div>
                <button @click="showDataAuthModal = false" class="w-full mt-6 py-3 rounded-xl text-sm font-bold btn-platform">Entendido</button>
            </div>
        </div>
    </template>

</div>

<script>
function creditForm() {
    return {
        step: {{ $credit->current_step ?? 1 }},
        loading: false,
        error: '',
        token: '{{ $credit->token }}',

        // Modals
        showTermsModal: false,
        showDataAuthModal: false,

        // Step 1
        documentType: '{{ $credit->document_type ?? '' }}',
        documentNumber: '{{ $credit->document_number ?? '' }}',
        termsAccepted: false,
        dataAuthAccepted: false,

        // Step 2
        clientPhone: '{{ $credit->client_phone ?? '' }}',
        otpSent: false,
        otpCode: '',
        otpVerified: false,
        otpCountdown: 0,
        otpTimer: null,
        datacredito: null,
        datacreditoBlocked: false,

        // Step 3
        references: [
            { full_name: '', phone: '', relationship: '', has_whatsapp: null, checking: false },
            { full_name: '', phone: '', relationship: '', has_whatsapp: null, checking: false }
        ],

        // Step 4
        clientName: '{{ $credit->client_name ?? '' }}',
        clientLastName: '{{ $credit->client_last_name ?? '' }}',
        clientEmail: '{{ $credit->client_email ?? '' }}',
        clientAddress: '{{ $credit->client_address ?? '' }}',
        clientCity: '{{ $credit->client_city ?? '' }}',
        clientState: '{{ $credit->client_state ?? '' }}',
        incomeSource: '{{ $credit->income_source ?? '' }}',
        monthlyIncome: '{{ $credit->monthly_income ?? '' }}',
        monthlyExpenses: '{{ $credit->monthly_expenses ?? '' }}',

        // Step 5
        decision: null,
        decisionDetails: null,

        // ==================== HELPERS ====================

        csrfToken() {
            return document.querySelector('meta[name="csrf-token"]').content;
        },

        async apiPost(url, data) {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken(),
                    'Accept': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const json = await response.json();

            if (!response.ok) {
                throw new Error(json.message || json.error || 'Ha ocurrido un error. Intenta nuevamente.');
            }

            return json;
        },

        // ==================== STEP 1 ====================

        canContinueStep1() {
            return this.documentType !== '' &&
                   this.documentNumber.length >= 5 &&
                   this.termsAccepted &&
                   this.dataAuthAccepted;
        },

        async submitStep1() {
            this.loading = true;
            this.error = '';

            try {
                await this.apiPost(`/solicitud/${this.token}/step`, {
                    step: 1,
                    document_type: this.documentType,
                    document_number: this.documentNumber,
                    terms_accepted: 1,
                    data_auth_accepted: 1,
                });
                this.step = 2;
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        // ==================== STEP 2 ====================

        async sendOtp() {
            this.loading = true;
            this.error = '';

            try {
                await this.apiPost(`/solicitud/${this.token}/send-otp`, {
                    phone: this.clientPhone,
                });
                this.otpSent = true;
                this.startOtpCountdown();
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        startOtpCountdown() {
            this.otpCountdown = 60;
            if (this.otpTimer) clearInterval(this.otpTimer);
            this.otpTimer = setInterval(() => {
                this.otpCountdown--;
                if (this.otpCountdown <= 0) {
                    clearInterval(this.otpTimer);
                    this.otpTimer = null;
                }
            }, 1000);
        },

        handleOtpInput(event, idx) {
            const value = event.target.value.replace(/[^0-9]/g, '');
            event.target.value = value;

            // Build OTP code from all inputs
            this.buildOtpCode();

            // Auto-focus next
            if (value && idx < 5) {
                const next = event.target.parentElement.querySelector(`[data-otp-index="${idx + 1}"]`);
                if (next) next.focus();
            }
        },

        handleOtpBackspace(event, idx) {
            if (!event.target.value && idx > 0) {
                const prev = event.target.parentElement.querySelector(`[data-otp-index="${idx - 1}"]`);
                if (prev) {
                    prev.focus();
                    prev.value = '';
                    this.buildOtpCode();
                }
            }
        },

        handleOtpPaste(event) {
            event.preventDefault();
            const pasted = (event.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            const container = event.target.parentElement;
            for (let i = 0; i < 6; i++) {
                const input = container.querySelector(`[data-otp-index="${i}"]`);
                if (input) input.value = pasted[i] || '';
            }
            this.buildOtpCode();
            // Focus last filled or the 6th
            const focusIdx = Math.min(pasted.length, 5);
            const focusInput = container.querySelector(`[data-otp-index="${focusIdx}"]`);
            if (focusInput) focusInput.focus();
        },

        buildOtpCode() {
            let code = '';
            const container = this.$refs.otpContainer || document.querySelector('[x-ref="otpContainer"]');
            if (!container) return;
            for (let i = 0; i < 6; i++) {
                const input = container.querySelector(`[data-otp-index="${i}"]`);
                code += (input ? input.value : '');
            }
            this.otpCode = code;
        },

        async verifyOtp() {
            this.loading = true;
            this.error = '';

            try {
                const result = await this.apiPost(`/solicitud/${this.token}/verify-otp`, {
                    phone: this.clientPhone,
                    code: this.otpCode,
                });
                this.otpVerified = true;
                if (this.otpTimer) clearInterval(this.otpTimer);

                // verifyOtp already returns datacredito data
                this.datacredito = result.datacredito || { score: 0, risk_level: 'N/A' };

                if (result.datacredito?.blocked || this.datacredito.score < 200) {
                    this.datacreditoBlocked = true;
                }
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        // ==================== STEP 3 ====================

        canContinueStep3() {
            return this.references.every(ref =>
                ref.full_name.trim() !== '' &&
                ref.phone.length >= 10 &&
                ref.relationship !== '' &&
                ref.has_whatsapp !== null
            );
        },

        async checkWhatsApp(idx) {
            const ref = this.references[idx];
            ref.checking = true;
            ref.has_whatsapp = null;

            try {
                const result = await this.apiPost(`/solicitud/${this.token}/check-whatsapp`, {
                    phone: ref.phone,
                });
                ref.has_whatsapp = result.has_whatsapp ?? false;
            } catch (e) {
                ref.has_whatsapp = false;
                this.error = e.message;
            } finally {
                ref.checking = false;
            }
        },

        async submitStep3() {
            this.loading = true;
            this.error = '';

            try {
                await this.apiPost(`/solicitud/${this.token}/step`, {
                    step: 3,
                    references: this.references.map(ref => ({
                        full_name: ref.full_name,
                        phone: ref.phone,
                        relationship: ref.relationship,
                        has_whatsapp: ref.has_whatsapp,
                    })),
                });
                this.step = 4;
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        // ==================== STEP 4 ====================

        canContinueStep4() {
            return this.clientName.trim() !== '' &&
                   this.clientLastName.trim() !== '' &&
                   this.clientEmail.trim() !== '' &&
                   this.clientAddress.trim() !== '' &&
                   this.clientCity.trim() !== '' &&
                   this.clientState.trim() !== '' &&
                   this.incomeSource !== '' &&
                   this.monthlyIncome !== '' &&
                   this.monthlyExpenses !== '';
        },

        async submitStep4() {
            this.loading = true;
            this.error = '';

            try {
                await this.apiPost(`/solicitud/${this.token}/step`, {
                    step: 4,
                    client_name: this.clientName,
                    client_last_name: this.clientLastName,
                    client_email: this.clientEmail,
                    client_address: this.clientAddress,
                    client_city: this.clientCity,
                    client_state: this.clientState,
                    income_source: this.incomeSource,
                    monthly_income: this.monthlyIncome,
                    monthly_expenses: this.monthlyExpenses,
                });
                this.step = 5;
                this.$nextTick(() => this.evaluateApplication());
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        // ==================== STEP 5 ====================

        async evaluateApplication() {
            this.error = '';

            try {
                const result = await this.apiPost(`/solicitud/${this.token}/step`, {
                    step: 5,
                });
                this.decision = result.decision || result.data?.decision || 'in_review';
                this.decisionDetails = result.details || result.data?.details || null;
            } catch (e) {
                this.error = e.message;
                this.decision = 'in_review';
            }
        },

        // ==================== INIT ====================

        init() {
            // If we're already on step 5, auto-evaluate
            if (this.step === 5) {
                this.$nextTick(() => this.evaluateApplication());
            }
        }
    };
}
</script>

</body>
</html>
