@props(['status'])

@php
    $color = match ($status) {
        'en attente' => 'yellow',
        'entretien'  => 'blue',
        'acceptée'   => 'green',
        'refusée'    => 'red',
        default      => 'gray',
    };
@endphp

<x-badge :color="$color" dot>{{ ucfirst($status) }}</x-badge>
