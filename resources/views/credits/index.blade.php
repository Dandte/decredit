@extends('layouts.app')
@section('title', 'Solicitudes de Credito')
@section('subtitle', 'Financiamiento de celulares')

@section('header-action')
<a href="{{ route('credits.create') }}" class="inline-flex items-center rounded-lg bg-platform px-3 md:px-4 py-2 text-sm font-semibold text-white shadow-sm bg-platform-hover transition">
    <svg class="-ml-0.5 mr-1.5 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    <span class="hidden sm:inline">Nueva Solicitud</span>
</a>
@endsection

@section('content')
<div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-900/5">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Folio</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Cliente</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Celular</th>
                    @if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Asesor</th>
                    @endif
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Precio</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Financiado</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Decision</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500">Estado</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($applications as $app)
                <tr class="hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-platform">
                        <a href="{{ route('credits.show', $app) }}">{{ $app->folio }}</a>
                        @if($app->contract_number)
                            <span class="block text-xs text-gray-400">{{ $app->contract_number }}</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900">
                        @if($app->client)
                            {{ $app->client->full_name }}
                        @elseif($app->client_name)
                            {{ $app->client_name }} {{ $app->client_last_name }}
                        @else
                            <span class="text-gray-400 italic">Pendiente</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">
                        @if($app->catalogProduct)
                            {{ $app->catalogProduct->name }}
                            <span class="block text-xs text-gray-400">{{ $app->catalogProduct->code }}</span>
                        @else
                            <span class="text-gray-400 italic">Sin asignar</span>
                        @endif
                    </td>
                    @if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $app->advisor->name }}</td>
                    @endif
                    <td class="whitespace-nowrap px-4 py-3 text-right text-sm text-gray-900">
                        @if($app->device_price > 0)
                            ${{ number_format($app->device_price, 2) }}
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right text-sm font-medium text-gray-900">
                        @if($app->financed_amount > 0)
                            ${{ number_format($app->financed_amount, 2) }}
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-center">
                        @if($app->decision)
                            @php
                                $decisionColors = [
                                    'pre_approved' => 'bg-green-100 text-green-800',
                                    'in_review' => 'bg-yellow-100 text-yellow-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                ];
                                $decisionLabels = [
                                    'pre_approved' => 'Pre-aprobado',
                                    'in_review' => 'En revision',
                                    'rejected' => 'Rechazado',
                                ];
                            @endphp
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $decisionColors[$app->decision] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $decisionLabels[$app->decision] ?? $app->decision }}
                            </span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-center">
                        @include('components.status-badge', ['status' => $app->status])
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('credits.show', $app) }}" class="text-platform hover:underline font-medium">Ver</a>
                            @if($app->canContinue())
                                <a href="{{ route('credits.continue', $app) }}" class="inline-flex items-center gap-1 rounded-lg btn-platform px-3 py-1.5 text-xs font-bold">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    Continuar
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-8 text-center text-sm text-gray-500">No hay solicitudes de credito</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($applications->hasPages())
    <div class="border-t border-gray-200 px-4 py-3">{{ $applications->links() }}</div>
    @endif
</div>
@endsection
