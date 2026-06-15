@props([
    'size'  => 'md',
    'color' => 'primary',
])

<span
    role="status"
    aria-label="Loading..."
    {{ $attributes->class(['spinner', 'spinner-' . $size, 'spinner-' . $color]) }}
></span>
