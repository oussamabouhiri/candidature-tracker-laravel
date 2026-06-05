@props(['label', 'value', 'color' => 'gray'])

@php
    $accent = match ($color) {
        'indigo' => 'border-indigo-500',
        'yellow' => 'border-yellow-400',
        'blue'   => 'border-blue-500',
        'green'  => 'border-green-500',
        'red'    => 'border-red-500',
        default  => 'border-gray-300',
    };

    $iconWrap = match ($color) {
        'indigo' => 'bg-indigo-50 text-indigo-600',
        'yellow' => 'bg-yellow-50 text-yellow-600',
        'blue'   => 'bg-blue-50 text-blue-600',
        'green'  => 'bg-green-50 text-green-600',
        'red'    => 'bg-red-50 text-red-600',
        default  => 'bg-gray-100 text-gray-600',
    };
@endphp

<div class="bg-white rounded-xl shadow-sm border border-gray-100 border-l-4 {{ $accent }} overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition duration-200">
    <div class="p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">{{ $label }}</p>
            <div class="p-2 rounded-lg {{ $iconWrap }}">
                {{ $slot }}
            </div>
        </div>
        <div class="mt-3">
            <h4 class="text-4xl font-extrabold text-gray-900">{{ $value }}</h4>
        </div>
    </div>
</div>
