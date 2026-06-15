@props([
    'title' => null,
    'activeItem' => null,
])

<x-layout.core :title="$title">
    {{-- App Shell --}}
    <div style="display: flex; min-height: 100vh;">

        {{-- Sidebar --}}
        <x-sidebar :active-item="$activeItem ?? null" />

        {{-- Main Content Area --}}
        <div style="flex: 1; display: flex; flex-direction: column; min-width: 0; overflow: hidden;">

            {{-- Topbar --}}
            <header style="
                height: 3.75rem;
                background-color: var(--bg-surface);
                border-bottom: 1px solid var(--border-default);
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0 1.5rem;
                position: sticky;
                top: 0;
                z-index: 30;
                flex-shrink: 0;
            ">
                {{-- Left: mobile menu + page title --}}
                <div style="display: flex; align-items: center; gap: 0.75rem; min-width: 0;">
                    {{-- Mobile menu toggle --}}
                    <button
                        onclick="toggleSidebar()"
                        style="display: none; align-items: center; justify-content: center; width: 2rem; height: 2rem; border-radius: var(--radius-sm); border: 1px solid var(--border-default); background: var(--bg-muted); cursor: pointer; color: var(--text-secondary); flex-shrink: 0;"
                        id="mobile-menu-btn"
                        aria-label="Buka menu"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>
                        </svg>
                    </button>

                    {{-- Page title --}}
                    <h1 style="font-size: 0.9375rem; font-weight: 600; color: var(--text-primary); margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $title ?? config('app.name', 'Student Orbit') }}
                    </h1>
                </div>

                {{-- Right: actions --}}
                <div style="display: flex; align-items: center; gap: 0.5rem; flex-shrink: 0;">
                    <x-toggle-theme />
                    <x-logout />
                </div>
            </header>

            {{-- Page Content --}}
            <main style="flex: 1; padding: 1.75rem; overflow-y: auto;">
                {{ $slot }}
            </main>

            {{-- Footer --}}
            <x-footer />

        </div>
    </div>

    <style>
        @media (max-width: 768px) {
            #mobile-menu-btn { display: flex !important; }
        }
    </style>
</x-layout.core>
