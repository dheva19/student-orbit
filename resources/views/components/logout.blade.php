@props([
    'action' => '/logout',
    'method' => 'POST',
    'label'  => 'Logout',
])

<form method="{{ $method === 'POST' ? 'POST' : 'GET' }}" action="{{ $action }}" id="logout-form">
    @if($method === 'POST')
        @csrf
    @endif
    <button
        type="submit"
        class="logout-btn"
        onclick="return confirm('Yakin ingin keluar?')"
        aria-label="Keluar dari aplikasi"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        <span>{{ $label }}</span>
    </button>
</form>
