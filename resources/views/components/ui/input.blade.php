@props([
    'type'        => 'text',
    'name'        => null,
    'id'          => null,
    'placeholder' => null,
    'value'       => null,
    'disabled'    => false,
    'error'       => null,
])

@php
    $uid = $id ?? ($name ? $name . '-' . uniqid() : 'input-' . uniqid());
    $isPassword = $type === 'password';
@endphp

<div class="w-full">
    @if($isPassword)
        {{-- Password wrapper dengan toggle visibility --}}
        <div class="input-password-wrapper">
            <input
                type="password"
                @if($name) name="{{ $name }}" @endif
                id="{{ $uid }}"
                @if($placeholder) placeholder="{{ $placeholder }}" @endif
                @if($value !== null) value="{{ $value }}" @endif
                @if($disabled) disabled @endif
                {{ $attributes->class(['form-input', 'error' => $error]) }}
            >
            <button
                type="button"
                class="input-password-toggle"
                aria-label="Toggle visibilitas password"
                onclick="
                    const inp = document.getElementById('{{ $uid }}');
                    const isHidden = inp.type === 'password';
                    inp.type = isHidden ? 'text' : 'password';
                    this.innerHTML = isHidden
                        ? `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24'/><line x1='1' y1='1' x2='23' y2='23'/></svg>`
                        : `<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><path d='M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z'/><circle cx='12' cy='12' r='3'/></svg>`;
                "
                tabindex="-1"
            >
                {{-- Eye icon (default: password hidden, show eye) --}}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
    @else
        <input
            type="{{ $type }}"
            @if($name) name="{{ $name }}" @endif
            @if($id) id="{{ $id }}" @endif
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            @if($value !== null) value="{{ $value }}" @endif
            @if($disabled) disabled @endif
            {{ $attributes->class(['form-input', 'error' => $error]) }}
        >
    @endif

    @if($error)
        <p class="form-error-msg">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ $error }}
        </p>
    @endif
</div>
