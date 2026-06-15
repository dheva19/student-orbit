@props([
    'activeItem' => null,
])

<div
    id="sidebar-overlay"
    class="sidebar-overlay"
    onclick="closeSidebar()"
    aria-hidden="true"
></div>

<aside id="main-sidebar" class="sidebar" aria-label="Navigasi utama">

    <div class="sidebar-header">
        <a href="/" class="sidebar-logo" aria-label="Student Orbit — Beranda">
            <div class="sidebar-logo-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
            </div>
            <span class="sidebar-logo-text">Student Orbit</span>
        </a>
        <button
            class="sidebar-toggle-btn"
            id="sidebar-toggle"
            onclick="toggleSidebar()"
            aria-label="Toggle sidebar"
            aria-expanded="true"
        >
            <svg id="sidebar-toggle-icon-open" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="M15 9l-3 3 3 3" />
            </svg>
            <svg id="sidebar-toggle-icon-closed" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none">
                <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="M9 9l3 3-3 3"/>
            </svg>
        </button>
    </div>

    <nav class="sidebar-nav">

        <span class="sidebar-section-title">Menu Utama</span>

        <a href="#" class="sidebar-item {{ $activeItem === 'dashboard' ? 'active' : '' }}" data-tooltip="Dashboard">
            <svg class="sidebar-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
            <span class="sidebar-item-label">Dashboard</span>
        </a>

        <a href="#" class="sidebar-item {{ $activeItem === 'students' ? 'active' : '' }}" data-tooltip="Siswa">
            <svg class="sidebar-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span class="sidebar-item-label">Siswa</span>
            <span class="sidebar-item-badge">24</span>
        </a>

        <a href="#" class="sidebar-item {{ $activeItem === 'classes' ? 'active' : '' }}" data-tooltip="Kelas">
            <svg class="sidebar-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
            </svg>
            <span class="sidebar-item-label">Kelas</span>
        </a>

        <a href="#" class="sidebar-item {{ $activeItem === 'schedule' ? 'active' : '' }}" data-tooltip="Jadwal">
            <svg class="sidebar-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <span class="sidebar-item-label">Jadwal</span>
        </a>

        <a href="#" class="sidebar-item {{ $activeItem === 'attendance' ? 'active' : '' }}" data-tooltip="Kehadiran">
            <svg class="sidebar-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
            <span class="sidebar-item-label">Kehadiran</span>
        </a>

        <a href="#" class="sidebar-item {{ $activeItem === 'grades' ? 'active' : '' }}" data-tooltip="Nilai">
            <svg class="sidebar-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
            </svg>
            <span class="sidebar-item-label">Nilai</span>
        </a>

        <span class="sidebar-section-title" style="margin-top: 0.5rem">Pengaturan</span>

        <a href="#" class="sidebar-item {{ $activeItem === 'settings' ? 'active' : '' }}" data-tooltip="Pengaturan">
            <svg class="sidebar-item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
            </svg>
            <span class="sidebar-item-label">Pengaturan</span>
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-item" style="cursor: default; pointer-events: none; gap: 0.5rem;">
            <div style="
                width: 2rem; height: 2rem; border-radius: 50%;
                background: linear-gradient(135deg, #5B6AF0, #8B5CF6);
                display: flex; align-items: center; justify-content: center;
                flex-shrink: 0; font-size: 0.75rem; font-weight: 700; color: white;
            " aria-hidden="true">A</div>
            <div class="sidebar-item-label" style="pointer-events: none;">
                <p style="font-size: 0.8125rem; font-weight: 600; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Admin User</p>
                <p style="font-size: 0.6875rem; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">admin@school.id</p>
            </div>
        </div>
    </div>

</aside>

<script>
    (function() {
        const sidebar = document.getElementById('main-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggleBtn = document.getElementById('sidebar-toggle');
        const iconOpen = document.getElementById('sidebar-toggle-icon-open');
        const iconClosed = document.getElementById('sidebar-toggle-icon-closed');
        const isMobile = () => window.innerWidth < 768;

        const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
        if (isCollapsed && !isMobile()) {
            sidebar.classList.add('collapsed');
            iconOpen.style.display = 'none';
            iconClosed.style.display = '';
            toggleBtn.setAttribute('aria-expanded', 'false');
        }

        window.toggleSidebar = function() {
            if (isMobile()) {
                sidebar.classList.toggle('mobile-open');
                const isOpen = sidebar.classList.contains('mobile-open');
                overlay.classList.toggle('visible', isOpen);
                toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            } else {
                const collapsed = sidebar.classList.toggle('collapsed');
                iconOpen.style.display = collapsed ? 'none' : '';
                iconClosed.style.display = collapsed ? '' : 'none';
                toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                localStorage.setItem('sidebar-collapsed', collapsed ? 'true' : 'false');
            }
        };

        window.closeSidebar = function() {
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('visible');
            toggleBtn.setAttribute('aria-expanded', 'false');
        };

        window.addEventListener('resize', () => {
            if (!isMobile()) {
                sidebar.classList.remove('mobile-open');
                overlay.classList.remove('visible');
            }
        });
    })();
</script>
