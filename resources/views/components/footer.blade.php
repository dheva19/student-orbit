@props([
    'version'   => '1.0.0',
    'copyright' => 'Student Orbit',
])

<footer class="app-footer">
    <p class="app-footer-text">
        &copy; {{ date('Y') }} {{ $copyright }}. Hak cipta dilindungi.
        @if($version)
            <span style="margin-left: 0.5rem; padding: 0.1rem 0.4rem; background: var(--bg-muted); border: 1px solid var(--border-default); border-radius: 0.25rem; font-size: 0.6875rem; font-family: monospace;">
                v{{ $version }}
            </span>
        @endif
    </p>
    <div class="app-footer-links">
        {{ $slot }}
        @if($slot->isEmpty())
            <a href="#" class="app-footer-link">Bantuan</a>
            <a href="#" class="app-footer-link">Kebijakan Privasi</a>
            <a href="#" class="app-footer-link">Tentang</a>
        @endif
    </div>
</footer>
