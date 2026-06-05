@props(['color' => 'gray', 'dot' => false])

@php
    $palette = match ($color) {
        'yellow' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
        'blue'   => 'bg-blue-100 text-blue-800 border-blue-200',
        'green'  => 'bg-green-100 text-green-800 border-green-200',
        'red'    => 'bg-red-100 text-red-800 border-red-200',
        'orange' => 'bg-orange-100 text-orange-800 border-orange-200',
        'indigo' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        default  => 'bg-gray-100 text-gray-700 border-gray-200',
    };

    $dotColor = match ($color) {
        'yellow' => 'bg-yellow-500',
        'blue'   => 'bg-blue-500',
        'green'  => 'bg-green-500',
        'red'    => 'bg-red-500',
        'orange' => 'bg-orange-500',
        'indigo' => 'bg-indigo-500',
        default  => 'bg-gray-400',
    };
@endphp

<span {{ $attributes->merge(['class' => "px-2.5 py-1 inline-flex items-center gap-1.5 text-xs leading-5 font-semibold rounded-full border $palette"]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
    @endif
    {{ $slot }}
</span>
