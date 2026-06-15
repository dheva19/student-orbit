@props([
    'variant' => 'primary',
    'dot'     => false,
])

<span {{ $attributes->class(['badge', 'badge-' . $variant]) }}>
    @if($dot)
        <span class="badge-dot" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>
