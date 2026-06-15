@props([
    'name'     => null,
    'id'       => null,
    'checked'  => false,
    'disabled' => false,
    'size'     => 'md',
    'label'    => null,
])

@php
    $uid = $id ?? ('toggle-' . uniqid());
@endphp

<label class="toggle-wrapper toggle-{{ $size }}" for="{{ $uid }}" @if($disabled) style="cursor:not-allowed;opacity:0.6;" @endif>
    <input
        type="checkbox"
        class="toggle-input"
        id="{{ $uid }}"
        @if($name) name="{{ $name }}" @endif
        @if($checked) checked @endif
        @if($disabled) disabled @endif
        {{ $attributes->except(['class', 'name', 'id', 'checked', 'disabled']) }}
    >
    <div class="toggle-track" aria-hidden="true">
        <span class="toggle-thumb"></span>
    </div>
    @if($label)
        <span class="toggle-label">{{ $label }}</span>
    @elseif($slot->isNotEmpty())
        <span class="toggle-label">{{ $slot }}</span>
    @endif
</label>
