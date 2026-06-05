@props(['priority'])

@php
    $color = match ($priority) {
        'basse'   => 'gray',
        'moyenne' => 'orange',
        'haute'   => 'red',
        default   => 'gray',
    };
@endphp

<x-badge :color="$color">{{ ucfirst($priority) }}</x-badge>
