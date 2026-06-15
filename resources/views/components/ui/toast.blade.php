@props([
    'position' => 'top-right',
])

{{-- Toast Container — letakkan sekali di layout --}}
<div id="toast-container" class="toast-container {{ $position }}" aria-live="polite" aria-atomic="false"></div>

<script>
window.Toast = (function() {
    const icons = {
        success: `<svg class="toast-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`,
        warning: `<svg class="toast-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
        danger:  `<svg class="toast-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`,
        info:    `<svg class="toast-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>`,
    };

    function dismiss(el) {
        el.classList.add('toast-out');
        el.addEventListener('animationend', () => el.remove(), { once: true });
    }

    function show({ message = '', title = '', variant = 'info', duration = 4000 }) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast toast-${variant}`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            ${icons[variant] || icons.info}
            <div class="toast-body">
                ${title ? `<p class="toast-title">${title}</p>` : ''}
                ${message ? `<p class="toast-msg">${message}</p>` : ''}
            </div>
            <button class="toast-close" aria-label="Tutup notifikasi">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
            ${duration > 0 ? `<div class="toast-progress" style="animation-duration:${duration}ms"></div>` : ''}
        `;

        toast.querySelector('.toast-close').addEventListener('click', () => dismiss(toast));
        container.appendChild(toast);

        if (duration > 0) {
            setTimeout(() => { if (toast.isConnected) dismiss(toast); }, duration);
        }

        return toast;
    }

    return {
        show,
        success: (msg, opts = {}) => show({ ...opts, message: msg, variant: 'success' }),
        warning: (msg, opts = {}) => show({ ...opts, message: msg, variant: 'warning' }),
        danger:  (msg, opts = {}) => show({ ...opts, message: msg, variant: 'danger'  }),
        info:    (msg, opts = {}) => show({ ...opts, message: msg, variant: 'info'    }),
    };
})();
</script>
