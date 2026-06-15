@props([
    'id'    => null,
    'align' => 'left',
])

@php
    $uid = $id ?? ('dropdown-' . uniqid());
@endphp

<div class="dropdown" id="{{ $uid }}" data-dropdown>

    {{-- Trigger --}}
    <div
        class="dropdown-trigger"
        onclick="Dropdown.toggle('{{ $uid }}')"
        aria-haspopup="true"
        aria-expanded="false"
        id="{{ $uid }}-trigger"
    >
        {{ $trigger }}
    </div>

    {{-- Menu --}}
    <div
        class="dropdown-menu align-{{ $align }}"
        role="menu"
        aria-labelledby="{{ $uid }}-trigger"
    >
        {{ $slot }}
    </div>

</div>

@once
<script>
window.Dropdown = (function() {
    // Close all open dropdowns
    function closeAll(except) {
        document.querySelectorAll('.dropdown.open').forEach(d => {
            if (d !== except) {
                d.classList.remove('open');
                const trigger = d.querySelector('.dropdown-trigger');
                if (trigger) trigger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function toggle(id) {
        const el = document.getElementById(id);
        if (!el) return;
        const isOpen = el.classList.contains('open');
        closeAll(isOpen ? null : el);
        el.classList.toggle('open', !isOpen);
        const trigger = el.querySelector('.dropdown-trigger');
        if (trigger) trigger.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
    }

    function close(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.remove('open');
            const trigger = el.querySelector('.dropdown-trigger');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }
    }

    // Close on outside click
    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown]')) closeAll();
    });

    // Close on ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAll();
    });

    return { toggle, close, closeAll };
})();
</script>
@endonce
