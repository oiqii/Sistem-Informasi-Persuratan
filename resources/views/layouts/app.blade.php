<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Sistem Informasi Persuratan'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @keyframes sip-page-enter {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        :root {
            --forest: #214a37;
            --forest-deep: #18382b;
            --sage: #55765d;
            --cream: #f6f2e8;
            --paper: #fffdf7;
            --sage-pale: #e7eee4;
            --ink-muted: #718074;
        }
        body { min-height: 100vh; background: var(--cream); color: var(--forest-deep); }
        .app-shell { display: flex; min-height: 100vh; }
        .app-sidebar { width: 240px; flex: 0 0 240px; background: #fbfaf5; border-right: 1px solid #e6e5d9; }
        .sidebar-brand { display: flex; min-height: 68px; align-items: center; gap: 10px; padding: 12px 14px; color: var(--forest-deep); text-decoration: none; }
        .sidebar-brand:hover { color: var(--forest-deep); }
        .app-brand-mark { display: inline-flex; width: 36px; height: 36px; flex: 0 0 auto; align-items: center; justify-content: center; border-radius: 11px; background: var(--forest); color: #fffdf7; }
        .sidebar-brand-title { font-size: .9rem; font-weight: 700; line-height: 1.15; }
        .sidebar-brand-subtitle { color: var(--ink-muted); font-size: .7rem; }
        .app-sidebar > .nav { flex-direction: column; align-items: stretch; gap: 4px !important; padding: 10px; }
        .app-main { min-width: 0; flex: 1; }
        .app-navbar { min-height: 68px; background: var(--forest-deep) !important; }
        .app-navbar .navbar-text { color: rgba(255,255,255,.72); font-size: .85rem; }
        .app-navbar .navbar-brand { color: #fffdf7; letter-spacing: -.02em; }
        .app-navbar .navbar-toggler { border-color: rgba(255,255,255,.3); }
        .app-navbar .navbar-toggler:focus { box-shadow: 0 0 0 .2rem rgba(220,231,215,.3); }
        .app-navbar .navbar-user { min-height: 38px; flex-direction: column; justify-content: center; line-height: 1.15; }
        .app-navbar form { margin: 0; }
        .app-navbar .navbar-user + form .btn { min-height: 38px; line-height: 1; }
        .app-content { min-width: 0; min-height: calc(100vh - 68px); padding-top: 26px !important; padding-bottom: 40px !important; }
        .app-content > * { animation: sip-page-enter .48s cubic-bezier(.2,.7,.2,1) both; }
        .app-content > *:nth-child(2) { animation-delay: .06s; }
        .app-content > *:nth-child(3) { animation-delay: .12s; }
        .app-content > *:nth-child(4) { animation-delay: .18s; }
        .app-content .card { overflow: hidden; border: 1px solid #e6e5d9 !important; border-radius: 14px; background: var(--paper); box-shadow: 0 5px 16px rgba(24,56,43,.04) !important; transition: transform .2s ease, box-shadow .2s ease; }
        .app-content .card:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(24,56,43,.07) !important; }
        .app-content .card-header, .app-content .card-footer { border-color: #e9e9e0; background: #fbfaf5; }
        .app-content .btn-primary { border-color: var(--forest); background: var(--forest); color: #fffdf7; transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease; }
        .app-content .btn-primary:hover, .app-content .btn-primary:focus { border-color: var(--forest-deep); background: var(--forest-deep); }
        .app-content .btn-outline-primary { border-color: #b7c8b3; color: var(--forest); }
        .app-content .btn-outline-primary:hover { border-color: var(--forest); background: var(--forest); color: #fffdf7; }
        .app-content .btn-outline-secondary { border-color: #d7dcd2; color: #5f6e62; }
        .app-content .btn-outline-secondary:hover { border-color: #b9c5b7; background: #f0f3eb; color: var(--forest-deep); }
        .app-content .form-control, .app-content .form-select { min-height: 42px; border-color: #dce1d8; border-radius: 9px; background-color: #fff; color: var(--forest-deep); }
        .app-content textarea.form-control { min-height: auto; }
        .app-content .form-control:focus, .app-content .form-select:focus { border-color: #91aa8d; box-shadow: 0 0 0 .2rem rgba(85,118,93,.13); }
        .app-content .form-label { color: #3e5746; font-size: .88rem; font-weight: 600; }
        .app-content .table { --bs-table-color: #435648; --bs-table-hover-bg: #f8f8f2; margin-bottom: 0; }
        .app-content .table > :not(caption) > * > * { padding: .75rem 1rem; border-bottom-color: #e9e9e0; }
        .app-content .table thead th { background: #f3f4ed; color: #647367; font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
        .app-content .table a:not(.btn) { color: var(--forest); font-weight: 600; }
        .app-content .badge.text-bg-primary { background: #55765d !important; }
        .app-content .badge.text-bg-info { background: #e7eee4 !important; color: #426a4b !important; }
        .app-content .badge.text-bg-secondary { background: #edf0ea !important; color: #68776a !important; }
        .app-content .badge.text-bg-success { background: #e4efe2 !important; color: #426a4b !important; }
        .app-content .badge.text-bg-warning { background: #f4eddd !important; color: #806b43 !important; }
        .app-content .page-link { border-color: #e1e5dc; color: var(--forest); }
        .app-content .page-item.active .page-link { border-color: var(--forest); background: var(--forest); color: #fffdf7; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; min-height: 40px; color: #536457; font-size: .88rem; text-decoration: none; transition: background .18s ease, color .18s ease, transform .18s ease; }
        .sidebar-link:hover { color: var(--forest-deep); background: #f0f3eb; transform: translateX(2px); }
        .sidebar-link.active { color: var(--forest-deep); background: var(--sage-pale); box-shadow: inset 3px 0 0 var(--sage); }
        .sidebar-link.sub-link { min-height: 36px; color: #778477; font-size: .82rem; }
        .sidebar-link.sub-link:hover { color: var(--forest-deep); }
        .sidebar-link .nav-icon { display: inline-flex; width: 18px; justify-content: center; color: #78907a; }
        .sidebar-link.active .nav-icon { color: var(--forest); }
        .sidebar-section-label { padding: 16px 12px 6px; color: #99a195; font-size: .65rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .app-offcanvas { background: #fbfaf5; }
        .app-offcanvas .nav { flex-direction: column; }
        .app-offcanvas .offcanvas-header { border-color: #e7e7dc !important; }
        .app-content .alert { border: 0; border-radius: 12px; box-shadow: 0 4px 14px rgba(24,56,43,.045); }
        .app-content .alert-success { background: #e6f0e5; color: #315940; }
        .app-content .alert-danger { background: #f7e9e3; color: #8a4438; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }
        @media (max-width: 767.98px) {
            .app-sidebar { display: none !important; }
            .app-content { min-height: calc(100vh - 68px); padding-top: 20px !important; }
            .sidebar-brand { display: none; }
        }
        @media print {
            .app-navbar, .app-sidebar, .app-offcanvas, .no-print, .alert { display: none !important; }
            .app-content { width: 100% !important; margin: 0 !important; padding: 0 !important; }
            body { background: #fff !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <aside class="app-sidebar d-none d-md-flex flex-column">
            <a class="sidebar-brand" href="{{ route('dashboard') }}">
                <span class="app-brand-mark" aria-hidden="true">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20c4.5-2.2 7-6.2 7-12-5.8 0-9.8 2.5-12 7"/><path d="M5 19c.8-3.1 3.2-5.5 7-7"/><path d="M12 12c.5 2.1 1.8 3.6 4 4.5"/></svg>
                </span>
                <span>
                    <span class="sidebar-brand-title d-block">SIP</span>
                    <span class="sidebar-brand-subtitle">Sistem Informasi Persuratan</span>
                </span>
            </a>
            <div class="border-top"></div>
            <nav class="nav flex-column gap-1 p-3" aria-label="Navigasi utama">
                @include('layouts.partials.sidebar')
            </nav>
        </aside>

        <div class="app-main">
            <nav class="app-navbar navbar navbar-dark sticky-top">
                <div class="container-fluid">
                    <button class="navbar-toggler d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Buka navigasi">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <a class="navbar-brand d-md-none d-flex align-items-center gap-2 fw-semibold" href="{{ route('dashboard') }}">Sistem Informasi Persuratan</a>
                    <span class="navbar-text d-none d-md-block">Sistem Informasi Persuratan / @yield('title', 'Dashboard')</span>
                    @auth
                        <div class="ms-auto d-flex align-items-center gap-3">
                            <span class="navbar-user d-none d-sm-flex text-end">
                                <span class="d-block fw-semibold small">{{ auth()->user()->name }}</span>
                                <small class="text-white-50">{{ ucfirst(auth()->user()->role) }}</small>
                            </span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-outline-light btn-sm rounded-pill px-3" type="submit">Keluar</button>
                            </form>
                        </div>
                    @endauth
                </div>
            </nav>

            <div class="app-offcanvas offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
                <div class="offcanvas-header border-bottom">
                    <h2 class="offcanvas-title fs-5" id="mobileSidebarLabel">Navigasi</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
                </div>
                <div class="offcanvas-body p-0">
                    <nav class="nav flex-column gap-1 p-3" aria-label="Navigasi utama">
                        @include('layouts.partials.sidebar')
                    </nav>
                </div>
            </div>

            <main class="app-content px-3 px-md-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
