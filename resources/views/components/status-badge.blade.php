@props(['status'])

@php
    $styles = [
        'active'     => 'bg-green-100 text-green-700',
        'inactive'   => 'bg-gray-100 text-gray-500',
        'suspended'  => 'bg-orange-100 text-orange-700',
        'draft'      => 'bg-gray-100 text-gray-700',
        'submitted'  => 'bg-blue-100 text-blue-700',
        'in_review'  => 'bg-yellow-100 text-yellow-800',
        'approved'   => 'bg-green-100 text-green-700',
        'rejected'   => 'bg-red-100 text-red-700',
        'completed'  => 'bg-emerald-100 text-emerald-700',
        'cancelled'  => 'bg-gray-100 text-gray-500',
    ];
    $labels = [
        'active'     => 'Activo',
        'inactive'   => 'Inactivo',
        'suspended'  => 'Suspendido',
        'draft'      => 'Borrador',
        'submitted'  => 'Enviada',
        'in_review'  => 'En revision',
        'approved'   => 'Aprobada',
        'rejected'   => 'Rechazada',
        'completed'  => 'Completada',
        'cancelled'  => 'Cancelada',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $styles[$status] ?? 'bg-gray-100 text-gray-700' }}">
    {{ $labels[$status] ?? ucfirst($status) }}
</span>
