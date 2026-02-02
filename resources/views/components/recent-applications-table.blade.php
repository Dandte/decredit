@props(['applications', 'showCompany' => false, 'showAdvisor' => true])

<div class="overflow-hidden rounded-xl border border-zinc-200 bg-white">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-zinc-200">
            <thead class="bg-zinc-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500">Folio</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500">Cliente</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500">Celular</th>
                    @if($showCompany)
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500">Empresa</th>
                    @endif
                    @if($showAdvisor)
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500">Asesor</th>
                    @endif
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-500">Financiado</th>
                    <th class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-zinc-500">Estado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100 bg-white">
                @forelse($applications as $app)
                <tr class="hover:bg-zinc-50 transition">
                    <td class="whitespace-nowrap px-4 py-3 text-sm font-mono font-medium text-emerald-600">
                        <a href="{{ route('credits.show', $app) }}" class="hover:underline">{{ $app->folio }}</a>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-zinc-900">{{ $app->client->full_name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-zinc-600">
                        {{ $app->catalogProduct->name }}
                        <span class="block text-xs text-zinc-400">{{ $app->catalogProduct->code }}</span>
                    </td>
                    @if($showCompany)
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-zinc-600">{{ $app->company->name }}</td>
                    @endif
                    @if($showAdvisor)
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-zinc-600">{{ $app->advisor->name }}</td>
                    @endif
                    <td class="whitespace-nowrap px-4 py-3 text-right text-sm font-medium text-zinc-900">${{ number_format($app->financed_amount, 2) }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-center text-sm">
                        @include('components.status-badge', ['status' => $app->status])
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ 5 + ($showCompany ? 1 : 0) + ($showAdvisor ? 1 : 0) }}" class="px-4 py-8 text-center text-sm text-zinc-400">
                        No hay solicitudes recientes
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
