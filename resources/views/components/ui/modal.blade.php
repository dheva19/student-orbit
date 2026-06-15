@props([
    'id'         => null,
    'title'      => null,
    'size'       => 'md',
    'persistent' => false,
])

@php
    $modalId = $id ?? ('modal-' . uniqid());
@endphp

<div
    id="{{ $modalId }}"
    class="modal-backdrop"
    role="dialog"
    aria-modal="true"
    @if($title) aria-labelledby="{{ $modalId }}-title" @endif
    @if(!$persistent) onclick="if(event.target===this) Modal.close('{{ $modalId }}')" @endif
>
    <div class="modal modal-{{ $size }}">

        {{-- Header --}}
        @if($title || !$persistent)
            <div class="modal-header">
                @if($title)
                    <h2 class="modal-title" id="{{ $modalId }}-title">{{ $title }}</h2>
                @else
                    <div></div>
                @endif
                @if(!$persistent)
                    <button
                        type="button"
                        class="modal-close"
                        onclick="Modal.close('{{ $modalId }}')"
                        aria-label="Tutup dialog"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                @endif
            </div>
        @endif

        {{-- Body --}}
        <div class="modal-body">
            {{ $slot }}
        </div>

        {{-- Footer --}}
        @isset($footer)
            <div class="modal-footer">
                {{ $footer }}
            </div>
        @endisset

    </div>
</div>

@once
<script>
window.Modal = (function() {
    function open(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('open');
        document.body.style.overflow = 'hidden';
        // Focus trap: focus first focusable element
        const focusable = el.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
        if (focusable.length) setTimeout(() => focusable[0].focus(), 50);
        // ESC to close
        el._escHandler = (e) => { if (e.key === 'Escape') close(id); };
        document.addEventListener('keydown', el._escHandler);
    }

    function close(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('open');
        document.body.style.overflow = '';
        if (el._escHandler) document.removeEventListener('keydown', el._escHandler);
    }

    return { open, close };
})();
</script>
@endonce
