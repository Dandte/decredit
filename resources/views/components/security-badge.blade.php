@props(['level'])

@php
    $styles = [
        'bajo'  => 'bg-red-100 text-red-700',
        'medio' => 'bg-yellow-100 text-yellow-800',
        'alto'  => 'bg-green-100 text-green-700',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $styles[$level] ?? 'bg-gray-100 text-gray-700' }}">
    {{ ucfirst($level) }}
</span>
