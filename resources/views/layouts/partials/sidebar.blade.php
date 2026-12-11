@php($role = auth()->user()->role)

<div class="nav flex-column gap-1">
    <div class="sidebar-section-label pt-1">Menu utama</div>
    <a class="sidebar-link rounded-3 px-3 {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">
        <span class="nav-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg></span>
        Dashboard
    </a>
    <a class="sidebar-link rounded-3 px-3 {{ request()->routeIs('surat-masuk.*') ? 'active fw-semibold' : '' }}" href="{{ route('surat-masuk.index') }}">
        <span class="nav-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg></span>
        Surat Masuk
    </a>
    @if (in_array($role, ['admin', 'staff'], true))
        <a class="sidebar-link sub-link rounded-3 px-3 ps-5" href="{{ route('surat-masuk.create') }}"><span class="nav-icon" aria-hidden="true">+</span>Catat Surat Masuk</a>
    @endif
    <a class="sidebar-link rounded-3 px-3 {{ request()->routeIs('surat-keluar.*') ? 'active fw-semibold' : '' }}" href="{{ route('surat-keluar.index') }}">
        <span class="nav-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"/><path d="m4 7 8 6 8-6"/><path d="m15 15 3 3m0-3-3 3"/></svg></span>
        Surat Keluar
    </a>
    @if (in_array($role, ['admin', 'staff'], true))
        <a class="sidebar-link sub-link rounded-3 px-3 ps-5" href="{{ route('surat-keluar.create') }}"><span class="nav-icon" aria-hidden="true">+</span>Catat Surat Keluar</a>
    @endif
    <a class="sidebar-link rounded-3 px-3 {{ request()->routeIs('disposisi.*') ? 'active fw-semibold' : '' }}" href="{{ route('disposisi.index') }}">
        <span class="nav-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h12"/><path d="m12 6 6 6-6 6"/><path d="M19 5h1v14h-1"/></svg></span>
        Disposisi
    </a>
    @if (in_array($role, ['admin', 'pimpinan'], true))
        <a class="sidebar-link sub-link rounded-3 px-3 ps-5" href="{{ route('disposisi.create') }}"><span class="nav-icon" aria-hidden="true">+</span>Buat Disposisi</a>
        <div class="sidebar-section-label">Laporan</div>
        <a class="sidebar-link rounded-3 px-3 {{ request()->routeIs('agenda.*') ? 'active fw-semibold' : '' }}" href="{{ route('agenda.index') }}">
            <span class="nav-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h6"/></svg></span>
            Buku Agenda
        </a>
        <a class="sidebar-link rounded-3 px-3 {{ request()->routeIs('laporan.*') ? 'active fw-semibold' : '' }}" href="{{ route('laporan.index') }}">
            <span class="nav-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5M4 19h17"/><path d="m7 15 4-4 3 2 6-7"/></svg></span>
            Laporan
        </a>
    @endif
</div>
