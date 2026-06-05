@props(['result' => null])

@php
    $value = $result ?: 'en attente';
    $color = match ($value) {
        'réussi' => 'green',
        'échoué' => 'red',
        default  => 'yellow',
    };
@endphp

<x-badge :color="$color" dot>{{ ucfirst($value) }}</x-badge>
