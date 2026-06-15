@props([
    'padding' => 'md',
    'hover'   => false,
    'shadow'  => false,
])

@php
    $classes = ['card'];
    if ($padding !== 'md') $classes[] = 'card-' . $padding;
    if ($hover)  $classes[] = 'card-hover';
    if ($shadow) $classes[] = 'card-shadow';
@endphp

<div {{ $attributes->class($classes) }}>
    {{ $slot }}
</div>
