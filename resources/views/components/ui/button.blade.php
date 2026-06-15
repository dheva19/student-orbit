@props([
    'variant' => 'primary',
    'size'    => 'md',
    'type'    => 'button',
    'disabled'=> false,
    'href'    => null,
])

@php
    $baseClass = 'btn btn-' . $variant . ' btn-' . $size;
    $isDisabled = $disabled ? 'disabled' : '';
@endphp

@if($href)
    <a
        href="{{ $href }}"
        {{ $attributes->class([$baseClass, $isDisabled]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->class([$baseClass]) }}
    >
        {{ $slot }}
    </button>
@endif
