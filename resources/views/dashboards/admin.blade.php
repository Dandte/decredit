@extends('layouts.app')

@section('title', 'Panel de Administracion')
@section('subtitle', 'Bienvenido de nuevo, gestiona toda la plataforma.')

@section('header-action')
<a href="{{ route('credits.create') }}" class="flex items-center gap-2 bg-platform-accent text-platform px-3 md:px-5 py-2 md:py-2.5 rounded-lg font-bold shadow-lg transition transform hover:-translate-y-0.5 text-sm md:text-base" style="color: var(--platform-color);">
    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    <span class="hidden sm:inline">Nueva Solicitud</span>
</a>
@endsection

@section('content')
<div class="max-w-6xl mx-auto space-y-6 md:space-y-8">

    <!-- SECCION 1: ACCIONES CRITICAS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">

        <!-- Tarjeta Principal: Nueva Solicitud -->
        <a href="{{ route('credits.create') }}" class="col-span-1 lg:col-span-2 bg-platform rounded-2xl p-6 text-white relative overflow-hidden shadow-xl group cursor-pointer transition hover:shadow-2xl">
            <div class="absolute right-0 top-0 w-64 h-64 rounded-full blur-3xl opacity-20 transform translate-x-1/2 -translate-y-1/2 group-hover:opacity-30 transition" style="background-color: var(--platform-accent);"></div>

            <div class="relative z-10 flex flex-col h-full justify-between">
                <div class="flex justify-between items-start">
                    <div class="p-3 bg-white/10 rounded-xl backdrop-blur-md">
                        <svg class="w-8 h-8 text-platform-accent" style="color: var(--platform-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="bg-platform-accent text-xs font-bold px-2 py-1 rounded" style="background-color: var(--platform-accent); color: var(--platform-color);">Accion Rapida</span>
                </div>

                <div class="mt-6">
                    <h3 class="text-xl md:text-2xl font-bold mb-1">Nueva Solicitud</h3>
                    <p class="text-white/70 text-sm">Iniciar un nuevo proceso de financiamiento.</p>
                </div>
            </div>
        </a>

        <!-- Tarjeta Secundaria: Solicitudes Pendientes -->
        <a href="{{ route('credits.index') }}" class="bg-white rounded-2xl p-6 border-l-4 border-amber-500 shadow-sm relative overflow-hidden group cursor-pointer hover:shadow-md transition">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-amber-50 rounded-xl">
                    <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                @if($stats['pending_review'] > 0)
                <span class="flex h-3 w-3 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                </span>
                @endif
            </div>
            <div class="mt-2">
                <span class="text-4xl font-extrabold text-slate-900">{{ $stats['pending_review'] }}</span>
                <h3 class="text-lg font-bold text-slate-800 leading-tight">Solicitudes pendientes</h3>
                <p class="text-xs text-slate-400 mt-1">{{ $stats['pending_review'] > 0 ? 'Requieren revision inmediata.' : 'Todo al dia.' }}</p>
            </div>
        </a>
    </div>

    <!-- SECCION 2: GRID OPERATIVO -->
    <div>
        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Gestion de Recursos</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            <!-- Usuarios -->
            <a href="{{ route('admin.users.index') }}" class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition cursor-pointer" style="--hover-border: var(--platform-accent);" onmouseenter="this.style.borderColor='var(--platform-accent)'" onmouseleave="this.style.borderColor=''">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <span class="text-slate-400 text-xs font-semibold uppercase">Usuarios</span>
                </div>
                <p class="text-2xl font-bold text-slate-900">{{ $stats['total_users'] }} <span class="text-sm font-normal text-slate-400">Activos</span></p>
            </a>

            <!-- Empresas -->
            <a href="{{ route('admin.companies.index') }}" class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition cursor-pointer" onmouseenter="this.style.borderColor='var(--platform-accent)'" onmouseleave="this.style.borderColor=''">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <span class="text-slate-400 text-xs font-semibold uppercase">Empresas</span>
                </div>
                <p class="text-2xl font-bold text-slate-900">{{ $stats['total_companies'] }} <span class="text-sm font-normal text-slate-400">Activas</span></p>
            </a>

            <!-- Sucursales -->
            <a href="{{ route('branches.index') }}" class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition cursor-pointer" onmouseenter="this.style.borderColor='var(--platform-accent)'" onmouseleave="this.style.borderColor=''">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                    </div>
                    <span class="text-slate-400 text-xs font-semibold uppercase">Sucursales</span>
                </div>
                <p class="text-2xl font-bold text-slate-900">{{ $stats['total_branches'] }} <span class="text-sm font-normal text-slate-400">Activas</span></p>
            </a>

            <!-- Clientes -->
            <a href="{{ route('clients.index') }}" class="bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition cursor-pointer" onmouseenter="this.style.borderColor='var(--platform-accent)'" onmouseleave="this.style.borderColor=''">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <span class="text-slate-400 text-xs font-semibold uppercase">Clientes</span>
                </div>
                <p class="text-2xl font-bold text-slate-900">{{ $stats['total_clients'] }} <span class="text-sm font-normal text-slate-400">Registrados</span></p>
            </a>
        </div>
    </div>

    <!-- SECCION: PROSPECTOS -->
    @if($stats['total_leads'] > 0 || $stats['new_leads'] > 0)
    <div>
        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Prospectos Web</h3>
        <a href="{{ route('admin.leads.index') }}" class="block bg-white p-5 md:p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition cursor-pointer relative overflow-hidden" onmouseenter="this.style.borderColor='var(--platform-accent)'" onmouseleave="this.style.borderColor=''">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--platform-accent) 15%, transparent); color: var(--platform-color);">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-lg">{{ $stats['total_leads'] }} Prospectos</h4>
                        <p class="text-xs text-slate-500">Clientes interesados desde la pagina publica</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @if($stats['new_leads'] > 0)
                    <span class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold" style="background-color: color-mix(in srgb, var(--platform-accent) 15%, transparent); color: var(--platform-color);">
                        <span class="w-2 h-2 rounded-full animate-pulse" style="background-color: var(--platform-accent);"></span>
                        {{ $stats['new_leads'] }} nuevos
                    </span>
                    @endif
                    <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
            </div>
        </a>
    </div>
    @endif

    <!-- SECCION 3: HERRAMIENTAS & IA -->
    <div>
        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Herramientas & IA</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
            <!-- AI Risk Evaluator Card -->
            <div onclick="document.getElementById('riskModal').classList.remove('hidden')" class="bg-platform p-6 rounded-2xl shadow-lg flex flex-col justify-between cursor-pointer hover:shadow-2xl transition group relative overflow-hidden" style="border: 1px solid color-mix(in srgb, var(--platform-color) 70%, white);">
                <div class="absolute top-0 right-0 p-4 opacity-20">
                    <svg class="w-16 h-16" style="color: var(--platform-accent);" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"/></svg>
                </div>
                <div class="flex items-center gap-4 relative z-10">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background-color: color-mix(in srgb, var(--platform-accent) 20%, transparent); color: var(--platform-accent); border: 1px solid color-mix(in srgb, var(--platform-accent) 30%, transparent);">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-white flex items-center gap-2">Evaluador de Riesgo IA <span class="text-xs px-1.5 rounded font-extrabold" style="background-color: var(--platform-accent); color: var(--platform-color);">BETA</span></h4>
                        <p class="text-xs text-white/60">Analisis instantaneo de credito</p>
                    </div>
                </div>
                <button class="mt-6 w-full py-2 bg-platform-accent font-bold rounded-lg text-sm transition shadow-lg" style="background-color: var(--platform-accent); color: var(--platform-color);">
                    Analizar Cliente
                </button>
            </div>

            <!-- Catalogo -->
            <a href="{{ route('catalog.index') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between cursor-pointer hover:shadow-md transition" onmouseenter="this.style.borderColor='var(--platform-accent)'" onmouseleave="this.style.borderColor=''">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">Catalogo</h4>
                        <p class="text-xs text-slate-500">Gestionar celulares</p>
                    </div>
                </div>
                <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <!-- Ajustes -->
            <a href="{{ route('admin.settings.edit') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between cursor-pointer hover:shadow-md transition" onmouseenter="this.style.borderColor='var(--platform-accent)'" onmouseleave="this.style.borderColor=''">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">Ajustes</h4>
                        <p class="text-xs text-slate-500">Configuracion</p>
                    </div>
                </div>
                <svg class="w-5 h-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

</div>

<!-- RISK EVALUATOR MODAL -->
<div id="riskModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-platform p-6 text-white relative">
            <button onclick="document.getElementById('riskModal').classList.add('hidden')" class="absolute top-4 right-4 text-white/60 hover:text-white">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <h3 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-6 h-6" style="color: var(--platform-accent);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Evaluador de Riesgo IA
            </h3>
            <p class="text-white/60 text-sm mt-1">Ingresa los datos para un analisis predictivo.</p>
        </div>

        <div class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Ingresos Mensuales ($)</label>
                <input type="number" id="riskIncome" placeholder="Ej: 1500" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none" style="--tw-ring-color: var(--platform-accent);">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Monto del Credito ($)</label>
                <input type="number" id="riskAmount" placeholder="Ej: 5000" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Historial Crediticio</label>
                <select id="riskHistory" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 focus:outline-none">
                    <option value="Bueno">Bueno / Sin deudas</option>
                    <option value="Regular">Regular / Pagos atrasados</option>
                    <option value="Malo">Malo / Reportado</option>
                </select>
            </div>

            <div id="riskResult" class="hidden p-4 bg-slate-50 rounded-lg border border-slate-200 mt-4 text-sm"></div>

            <button id="btnAnalyze" onclick="analyzeRisk()" class="w-full bg-platform-accent font-bold py-3.5 rounded-xl shadow-lg transition flex items-center justify-center gap-2" style="background-color: var(--platform-accent); color: var(--platform-color);">
                <span>Generar Analisis</span>
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const apiKey = "{{ config('services.gemini.api_key', '') }}";
    const platformName = "{{ $platformName ?? 'DEKREDIT' }}";

    async function analyzeRisk() {
        const income = document.getElementById('riskIncome').value;
        const amount = document.getElementById('riskAmount').value;
        const history = document.getElementById('riskHistory').value;
        const btn = document.getElementById('btnAnalyze');
        const resultDiv = document.getElementById('riskResult');

        if (!income || !amount) { alert("Por favor completa los campos"); return; }

        const originalBtnText = btn.innerHTML;
        btn.innerHTML = '<div class="typing-indicator flex items-center justify-center gap-1"><span></span><span></span><span></span></div>';
        btn.disabled = true;
        resultDiv.classList.add('hidden');

        const prompt = `Actua como analista de riesgo senior para ${platformName}. Evalua: Ingresos $${income}, Monto $${amount}, Historial ${history}. Responde JSON: {"decision":"Aprobar" o "Rechazar", "reason":"Explicacion corta"}.`;

        try {
            const response = await fetch(`https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=${apiKey}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ contents: [{ parts: [{ text: prompt }] }] })
            });
            const data = await response.json();
            const text = data.candidates[0].content.parts[0].text.replace(/```json|```/g, '').trim();
            const json = JSON.parse(text);
            const isApproved = json.decision.toLowerCase().includes("aprobar");

            resultDiv.className = `p-4 rounded-lg border mt-4 text-sm ${isApproved ? 'text-green-700 bg-green-50 border-green-200' : 'text-red-700 bg-red-50 border-red-200'}`;
            resultDiv.innerHTML = `<p class="font-bold text-lg mb-1">${isApproved ? 'APROBADO' : 'RECHAZADO'}</p><p>${json.reason}</p>`;
            resultDiv.classList.remove('hidden');
        } catch (e) {
            console.error(e);
            resultDiv.className = 'p-4 rounded-lg border mt-4 text-sm bg-slate-50 border-slate-200 text-slate-700';
            resultDiv.innerHTML = '<p class="font-bold">Error consultando la IA</p>';
            resultDiv.classList.remove('hidden');
        }

        btn.innerHTML = originalBtnText;
        btn.disabled = false;
    }
</script>
@endpush
