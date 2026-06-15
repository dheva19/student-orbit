@props([
    'active' => false,
    'href'   => null,
])

<li class="breadcrumb-item {{ $active ? 'active' : '' }}">
    {{-- Separator — disembunyikan via CSS pada li:first-child --}}
    <span class="breadcrumb-sep" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"/>
        </svg>
    </span>

    @if($active || !$href)
        <span aria-current="page">{{ $slot }}</span>
    @else
        <a href="{{ $href }}">{{ $slot }}</a>
    @endif
</li>
