@extends('layouts.app')
@section('title', 'Solicitud ' . $credit->folio)
@section('subtitle', 'Detalle de la solicitud de credito')

@section('header-action')
@include('components.status-badge', ['status' => $credit->status])
@endsection

@section('content')
<div class="mx-auto max-w-3xl space-y-4 md:space-y-6">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('credits.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-700">
            <svg class="mr-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Volver a Solicitudes
        </a>
        @if($credit->canContinue())
            <a href="{{ route('credits.continue', $credit) }}" class="inline-flex items-center gap-1.5 rounded-lg btn-platform px-4 py-2 text-sm font-bold">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                Continuar solicitud
            </a>
        @endif
    </div>

    {{-- Contract number if exists --}}
    @if($credit->contract_number)
    <div class="rounded-xl bg-platform p-4 md:p-6 shadow-sm text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs opacity-80 uppercase tracking-wider font-bold">Numero de Contrato</p>
                <p class="text-xl font-extrabold font-mono tracking-wider">{{ $credit->contract_number }}</p>
            </div>
            @if($credit->decision)
                @php
                    $decisionColors = [
                        'pre_approved' => 'bg-green-400/20 text-green-100',
                        'in_review' => 'bg-yellow-400/20 text-yellow-100',
                        'rejected' => 'bg-red-400/20 text-red-100',
                    ];
                    $decisionLabels = [
                        'pre_approved' => 'Pre-aprobado',
                        'in_review' => 'En revision',
                        'rejected' => 'Rechazado',
                    ];
                @endphp
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $decisionColors[$credit->decision] ?? '' }}">
                    {{ $decisionLabels[$credit->decision] ?? $credit->decision }}
                </span>
            @endif
        </div>
    </div>
    @endif

    {{-- General info --}}
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Informacion General</h2>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Folio</dt>
                <dd class="mt-1 text-sm font-mono font-bold text-gray-900">{{ $credit->folio }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Asesor</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->advisor->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Empresa</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->company?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Sucursal</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->branch?->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fecha de creacion</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->created_at->format('d/m/Y H:i') }}</dd>
            </div>
            @if($credit->submitted_at)
            <div>
                <dt class="text-sm font-medium text-gray-500">Enviada</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->submitted_at->format('d/m/Y H:i') }}</dd>
            </div>
            @endif
            @if($credit->reviewed_at)
            <div>
                <dt class="text-sm font-medium text-gray-500">Revisada</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->reviewed_at->format('d/m/Y H:i') }}</dd>
            </div>
            @endif
            @if($credit->reviewer)
            <div>
                <dt class="text-sm font-medium text-gray-500">Revisada por</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->reviewer->name }}</dd>
            </div>
            @endif
        </dl>
    </div>

    {{-- Client data --}}
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Datos del Cliente</h2>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Nombre</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    @if($credit->client)
                        {{ $credit->client->full_name }}
                    @elseif($credit->client_name)
                        {{ $credit->client_name }} {{ $credit->client_last_name }}
                    @else
                        <span class="text-gray-400 italic">Pendiente</span>
                    @endif
                </dd>
            </div>
            @if($credit->document_number)
            <div>
                <dt class="text-sm font-medium text-gray-500">Documento</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->document_type }} {{ $credit->document_number }}</dd>
            </div>
            @endif
            @if($credit->client_phone)
            <div>
                <dt class="text-sm font-medium text-gray-500">Celular</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->client_phone }}</dd>
            </div>
            @endif
            @if($credit->client_email)
            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->client_email }}</dd>
            </div>
            @endif
            @if($credit->client_address)
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Direccion</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    {{ $credit->client_address }}
                    @if($credit->client_city || $credit->client_state)
                        — {{ $credit->client_city }}{{ $credit->client_city && $credit->client_state ? ', ' : '' }}{{ $credit->client_state }}
                    @endif
                </dd>
            </div>
            @endif
            @if($credit->income_source)
            <div>
                <dt class="text-sm font-medium text-gray-500">Origen de ingresos</dt>
                <dd class="mt-1 text-sm text-gray-900">
                    @php
                        $incomeLabels = ['empleado' => 'Empleado', 'independiente' => 'Independiente', 'pensionado' => 'Pensionado', 'otro' => 'Otro'];
                    @endphp
                    {{ $incomeLabels[$credit->income_source] ?? $credit->income_source }}
                </dd>
            </div>
            @endif
            @if($credit->monthly_income)
            <div>
                <dt class="text-sm font-medium text-gray-500">Ingresos mensuales</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">${{ number_format($credit->monthly_income, 0) }}</dd>
            </div>
            @endif
            @if($credit->monthly_expenses)
            <div>
                <dt class="text-sm font-medium text-gray-500">Gastos mensuales</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-900">${{ number_format($credit->monthly_expenses, 0) }}</dd>
            </div>
            @endif
            @if($credit->terms_accepted_at)
            <div>
                <dt class="text-sm font-medium text-gray-500">Terminos aceptados</dt>
                <dd class="mt-1 text-sm text-green-700 font-semibold">{{ $credit->terms_accepted_at->format('d/m/Y H:i') }}</dd>
            </div>
            @endif
            @if($credit->data_auth_accepted_at)
            <div>
                <dt class="text-sm font-medium text-gray-500">Autorizacion datos</dt>
                <dd class="mt-1 text-sm text-green-700 font-semibold">{{ $credit->data_auth_accepted_at->format('d/m/Y H:i') }}</dd>
            </div>
            @endif
        </dl>
    </div>

    {{-- References --}}
    @if($credit->references && $credit->references->count() > 0)
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Referencias ({{ $credit->references->count() }})</h2>
        <div class="space-y-3">
            @foreach($credit->references as $ref)
            <div class="flex items-start gap-4 rounded-lg bg-gray-50 p-4">
                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center">
                    <svg class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-900">{{ $ref->full_name }}</p>
                    <p class="text-xs text-gray-500">{{ $ref->relationship }}</p>
                    <div class="mt-1 flex items-center gap-3 flex-wrap">
                        <span class="text-sm text-gray-600">{{ $ref->phone }}</span>
                        @if($ref->has_whatsapp)
                            <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 text-xs font-bold text-green-700">
                                <svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                                WhatsApp
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">
                                Sin WhatsApp
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Product --}}
    @if($credit->catalogProduct)
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Celular</h2>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <dt class="text-sm font-medium text-gray-500">Nombre</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->catalogProduct->name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Modelo / Codigo</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->catalogProduct->model }} ({{ $credit->catalogProduct->code }})</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Nivel de Seguridad</dt>
                <dd class="mt-1">@include('components.security-badge', ['level' => $credit->catalogProduct->security_level])</dd>
            </div>
        </dl>
    </div>
    @endif

    {{-- Financial details --}}
    @if($credit->device_price > 0)
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Detalles Financieros</h2>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <dt class="text-sm font-medium text-gray-500">Precio del Celular</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($credit->device_price, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Enganche</dt>
                <dd class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($credit->down_payment, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Monto Financiado</dt>
                <dd class="mt-1 text-lg font-semibold text-platform">${{ number_format($credit->financed_amount, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Plazo</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->term_fortnights }} quincenas</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Pago Quincenal</dt>
                <dd class="mt-1 text-lg font-semibold" style="color: var(--platform-accent);">${{ number_format($credit->biweekly_payment, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Tasa de Interes</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->interest_rate }}%</dd>
            </div>
        </dl>
        @if($credit->notes)
        <div class="mt-4 border-t border-gray-200 pt-4">
            <dt class="text-sm font-medium text-gray-500">Notas</dt>
            <dd class="mt-1 text-sm text-gray-900">{{ $credit->notes }}</dd>
        </div>
        @endif
    </div>
    @endif

    {{-- Decision + DataCredito --}}
    @if($credit->decision)
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Decision</h2>
        <div class="flex items-center gap-3 mb-4">
            @php
                $decisionBadges = [
                    'pre_approved' => ['bg-green-100 text-green-800', 'Pre-aprobado'],
                    'in_review' => ['bg-yellow-100 text-yellow-800', 'En revision'],
                    'rejected' => ['bg-red-100 text-red-800', 'Rechazado'],
                ];
                $badge = $decisionBadges[$credit->decision] ?? ['bg-gray-100 text-gray-800', $credit->decision];
            @endphp
            <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
        </div>
        @if($credit->datacreditoReport)
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            <div>
                <dt class="font-medium text-gray-500">Score DataCredito</dt>
                <dd class="mt-1 text-2xl font-extrabold text-gray-900">{{ $credit->datacreditoReport->score }}</dd>
            </div>
            <div>
                <dt class="font-medium text-gray-500">Nivel de Riesgo</dt>
                <dd class="mt-1">
                    @php
                        $riskColors = [
                            'bajo' => 'bg-green-100 text-green-800',
                            'medio' => 'bg-yellow-100 text-yellow-800',
                            'alto' => 'bg-orange-100 text-orange-800',
                            'muy_alto' => 'bg-red-100 text-red-800',
                        ];
                    @endphp
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold {{ $riskColors[$credit->datacreditoReport->risk_level] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst(str_replace('_', ' ', $credit->datacreditoReport->risk_level)) }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="font-medium text-gray-500">Consultado</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $credit->datacreditoReport->consulted_at?->format('d/m/Y H:i') ?? $credit->datacreditoReport->created_at->format('d/m/Y H:i') }}</dd>
            </div>
        </div>
        @endif
        @if($credit->decision_details && is_array($credit->decision_details))
        <div class="mt-4 border-t border-gray-200 pt-4">
            <p class="text-sm font-medium text-gray-500 mb-2">Detalle de evaluacion</p>
            <div class="space-y-1.5">
                @foreach($credit->decision_details as $key => $val)
                    @if(!is_array($val))
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">{{ ucfirst(str_replace('_', ' ', $key)) }}</span>
                        <span class="font-semibold text-gray-800">{{ is_bool($val) ? ($val ? 'Si' : 'No') : $val }}</span>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- Veriff verification --}}
    @if($credit->veriff_status)
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Verificacion de Identidad</h2>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Estado Veriff</dt>
                <dd class="mt-1">
                    @if($credit->veriff_status === 'approved')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Verificado
                        </span>
                    @elseif($credit->veriff_status === 'declined')
                        <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-800">Rechazado</span>
                    @elseif($credit->veriff_status === 'expired')
                        <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-800">Expirado</span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-xs font-bold text-yellow-800">Pendiente</span>
                    @endif
                </dd>
            </div>
            @if($credit->veriff_verified_at)
            <div>
                <dt class="text-sm font-medium text-gray-500">Verificado el</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->veriff_verified_at->format('d/m/Y H:i') }}</dd>
            </div>
            @endif
        </dl>
    </div>
    @endif

    {{-- Device enrollment --}}
    @if($credit->device_imei)
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Dispositivo</h2>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">IMEI</dt>
                <dd class="mt-1 text-sm font-mono font-bold text-gray-900">{{ $credit->device_imei }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Estado de Enrolamiento</dt>
                <dd class="mt-1">
                    @if($credit->enrollment_status === 'enrolled')
                        <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-bold text-green-800">Enrolado</span>
                    @elseif($credit->enrollment_status === 'failed')
                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-bold text-red-800">Fallido</span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-bold text-yellow-800">Pendiente</span>
                    @endif
                </dd>
            </div>
            @if($credit->enrolled_at)
            <div>
                <dt class="text-sm font-medium text-gray-500">Enrolado el</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $credit->enrolled_at->format('d/m/Y H:i') }}</dd>
            </div>
            @endif
        </dl>
    </div>
    @endif

    {{-- Actions --}}
    <div class="rounded-xl bg-white p-4 md:p-6 shadow-sm ring-1 ring-gray-900/5">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Acciones</h2>
        <div class="flex flex-wrap gap-3">
            @if($credit->canContinue())
            <a href="{{ route('credits.continue', $credit) }}" class="inline-flex items-center gap-1.5 rounded-md btn-platform px-4 py-2 text-sm font-semibold">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                Continuar solicitud
            </a>
            @endif

            @if($credit->status === 'draft' && auth()->user()->hasAnyRole(['admin', 'administrador_empresa', 'asesor']))
            <form action="{{ route('credits.update-status', $credit) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="submitted">
                <button type="submit" class="rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">Enviar a Revision</button>
            </form>
            @endif

            @if(in_array($credit->status, ['submitted', 'in_review']) && auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
            <form action="{{ route('credits.update-status', $credit) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="approved">
                <button type="submit" class="rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500">Aprobar</button>
            </form>
            <form action="{{ route('credits.update-status', $credit) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="rejected">
                <button type="submit" class="rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500">Rechazar</button>
            </form>
            @endif

            @if(!in_array($credit->status, ['cancelled', 'completed', 'rejected']))
            <form action="{{ route('credits.update-status', $credit) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="cancelled">
                <button type="submit" class="rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500">Cancelar Solicitud</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
