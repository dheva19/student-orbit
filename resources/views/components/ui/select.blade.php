@props([
    'name'        => null,
    'id'          => null,
    'placeholder' => null,
    'disabled'    => false,
    'error'       => null,
])

<div class="w-full">
    <select
        @if($name) name="{{ $name }}" @endif
        @if($id) id="{{ $id }}" @endif
        @if($disabled) disabled @endif
        {{ $attributes->class(['form-select', 'error' => $error]) }}
    >
        @if($placeholder)
            <option value="" disabled selected>{{ $placeholder }}</option>
        @endif
        {{ $slot }}
    </select>
    @if($error)
        <p class="form-error-msg">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ $error }}
        </p>
    @endif
</div>
