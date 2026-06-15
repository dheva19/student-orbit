@props([
    'title' => null,
])

<x-layout.core :title="$title">
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; background-color: var(--bg-base); position: relative;">
        
        {{-- Theme toggle float --}}
        <div style="position: absolute; top: 1.5rem; right: 1.5rem;">
            <x-toggle-theme />
        </div>

        <div style="width: 100%; max-width: 26rem;">
            {{-- Logo --}}
            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.75rem; margin-bottom: 2rem;">
                <div style="width: 3rem; height: 3rem; border-radius: var(--radius-base); background: linear-gradient(135deg, var(--color-primary), #8B5CF6); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(91,106,240,0.3);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <h1 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); letter-spacing: -0.02em; margin: 0;">
                    {{ config('app.name', 'Student Orbit') }}
                </h1>
            </div>

            {{ $slot }}

        </div>
    </div>
</x-layout.core>
