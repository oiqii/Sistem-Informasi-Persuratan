@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .dashboard-welcome {
            position: relative;
            overflow: hidden;
            border: 0;
            border-radius: 18px;
            background: linear-gradient(118deg, #18382b 0%, #28563e 68%, #527355 100%);
            color: #fffdf7;
            box-shadow: 0 12px 28px rgba(24,56,43,.12);
        }
        .dashboard-welcome::after {
            position: absolute;
            top: -105px;
            right: -40px;
            width: 310px;
            height: 310px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            content: "";
            box-shadow: 0 0 0 36px rgba(255,255,255,.035), 0 0 0 72px rgba(255,255,255,.025);
        }
        .welcome-content { position: relative; z-index: 1; }
        .welcome-kicker { color: #d3e1cf; font-size: .73rem; font-weight: 700; letter-spacing: .14em; }
        .welcome-copy { max-width: 620px; color: #d6e1d5; }
        .welcome-date { border: 1px solid rgba(255,255,255,.2); border-radius: 14px; background: rgba(255,255,255,.09); color: #fffdf7; }
        .welcome-date small { color: #d3e1cf; letter-spacing: .12em; }
        .stat-card {
            position: relative;
            overflow: hidden;
            border: 1px solid #e6e5d9;
            border-radius: 14px;
            background: var(--paper);
            box-shadow: 0 5px 16px rgba(24,56,43,.04);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 9px 22px rgba(24,56,43,.08); }
        .stat-card::before { position: absolute; inset: 0 auto 0 0; width: 4px; background: var(--card-accent); content: ""; }
        .stat-icon { display: inline-flex; width: 44px; height: 44px; align-items: center; justify-content: center; border-radius: 14px; background: var(--icon-bg); color: var(--card-accent); }
        .stat-label { color: #718074; font-size: .82rem; font-weight: 600; }
        .stat-value { color: #18382b; font-size: 2.2rem; font-weight: 700; letter-spacing: -.055em; line-height: 1.1; }
        .stat-link { display: inline-flex; align-items: center; gap: 7px; color: var(--forest); font-size: .85rem; font-weight: 600; text-decoration: none; }
        .stat-link:hover { color: var(--forest-deep); }
        .dashboard-section-title { color: #18382b; font-size: 1.02rem; font-weight: 700; letter-spacing: -.02em; }
        .quick-link { display: flex; height: 100%; align-items: flex-start; gap: 13px; border: 1px solid #e6e5d9; border-radius: 14px; background: var(--paper); color: inherit; text-decoration: none; transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease; }
        .quick-link:hover { transform: translateY(-2px); border-color: #bdcdbb; box-shadow: 0 8px 18px rgba(24,56,43,.07); color: inherit; }
        .quick-icon { display: inline-flex; width: 42px; height: 42px; flex: 0 0 auto; align-items: center; justify-content: center; border-radius: 12px; background: #e7eee4; color: #426a4b; }
        .quick-link p { color: #718074; font-size: .83rem; line-height: 1.5; }
        @media (max-width: 575.98px) {
            .dashboard-welcome { border-radius: 16px; }
            .stat-value { font-size: 2rem; }
        }
    </style>
@endpush

@section('content')
    <section class="dashboard-welcome mb-4 p-4">
        <div class="welcome-content d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-4">
            <div>
                <div class="welcome-kicker mb-3">SISTEM INFORMASI PERSURATAN</div>
                <h1 class="h2 fw-semibold mb-2">Selamat datang, {{ auth()->user()->name }}</h1>
                <p class="welcome-copy mb-0">Pantau surat masuk, surat keluar, dan tindak lanjut disposisi dari satu tempat.</p>
            </div>
            <div class="welcome-date d-flex flex-column px-3 py-2">
                <small class="mb-1">HAK AKSES</small>
                <span class="fw-semibold">{{ ucfirst(auth()->user()->role) }}</span>
                <small class="mt-2">{{ now()->format('d/m/Y') }}</small>
            </div>
        </div>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100 p-4" style="--card-accent:#55765d;--icon-bg:#e7eee4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-label">SURAT MASUK</span>
                    <span class="stat-icon" aria-hidden="true"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg></span>
                </div>
                <div class="stat-value mb-3">{{ number_format($summary['suratMasuk']) }}</div>
                <a class="stat-link" href="{{ route('surat-masuk.index') }}">Lihat daftar <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100 p-4" style="--card-accent:#a17b45;--icon-bg:#f4eddd">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-label">SURAT KELUAR</span>
                    <span class="stat-icon" aria-hidden="true"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"/><path d="m4 7 8 6 8-6"/><path d="M14 15h5m-2-2 2 2-2 2"/></svg></span>
                </div>
                <div class="stat-value mb-3">{{ number_format($summary['suratKeluar']) }}</div>
                <a class="stat-link" href="{{ route('surat-keluar.index') }}">Lihat daftar <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100 p-4" style="--card-accent:#a17b45;--icon-bg:#f4eddd">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-label">DISPOSISI MENUNGGU</span>
                    <span class="stat-icon" aria-hidden="true"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                </div>
                <div class="stat-value mb-3">{{ number_format($summary['disposisiMenunggu']) }}</div>
                <a class="stat-link" href="{{ route('disposisi.index') }}">Perlu ditindaklanjuti <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100 p-4" style="--card-accent:#55765d;--icon-bg:#e7eee4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="stat-label">DISPOSISI DALAM PROSES</span>
                    <span class="stat-icon" aria-hidden="true"><svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h12"/><path d="m12 6 6 6-6 6"/><path d="M19 5h1v14h-1"/></svg></span>
                </div>
                <div class="stat-value mb-3">{{ number_format($summary['disposisiProses']) }}</div>
                <a class="stat-link" href="{{ route('disposisi.index') }}">Pantau progres <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </div>

    <section class="card border-0 shadow-sm mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 px-4 py-3">
            <div>
                <h2 class="dashboard-section-title mb-1">Aktivitas surat terbaru</h2>
                <p class="small text-secondary mb-0">Catatan surat masuk dan keluar terkini.</p>
            </div>
            @if (in_array(auth()->user()->role, ['admin', 'pimpinan'], true))
                <a class="btn btn-sm btn-outline-primary" href="{{ route('agenda.index') }}">Buka buku agenda</a>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Jenis surat</th>
                        <th>Agenda / nomor surat</th>
                        <th>Pihak</th>
                        <th>Perihal</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentActivity as $activity)
                        <tr>
                            <td>
                                <span class="badge {{ $activity->jenis === 'Surat Masuk' ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $activity->jenis }}
                                </span>
                            </td>
                            <td>
                                @if ($activity->jenis === 'Surat Masuk')
                                    <a href="{{ route('surat-masuk.show', $activity->id) }}">{{ $activity->nomor_agenda }}</a>
                                @else
                                    <a href="{{ route('surat-keluar.show', $activity->id) }}">{{ $activity->nomor_agenda }}</a>
                                @endif
                                <div class="small text-secondary">{{ $activity->nomor_surat }}</div>
                            </td>
                            <td>{{ $activity->pihak }}</td>
                            <td>{{ $activity->perihal }}</td>
                            <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($activity->tanggal)->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-secondary py-4" colspan="5">Belum ada aktivitas surat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="row g-3">
        <div class="col-12">
            <h2 class="dashboard-section-title mb-3">Akses cepat</h2>
        </div>
        <div class="col-12 col-lg-4">
            <a class="quick-link p-3 p-lg-4" href="{{ route('surat-masuk.index') }}">
                <span class="quick-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg></span>
                <span><strong class="d-block mb-1">Kelola surat masuk</strong><p class="mb-0">Buka daftar surat dan periksa informasi penerimaan.</p></span>
            </a>
        </div>
        <div class="col-12 col-lg-4">
            <a class="quick-link p-3 p-lg-4" href="{{ route('surat-keluar.index') }}">
                <span class="quick-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"/><path d="m4 7 8 6 8-6"/></svg></span>
                <span><strong class="d-block mb-1">Kelola surat keluar</strong><p class="mb-0">Telusuri surat yang telah dicatat untuk dikirim.</p></span>
            </a>
        </div>
        <div class="col-12 col-lg-4">
            <a class="quick-link p-3 p-lg-4" href="{{ route('disposisi.index') }}">
                <span class="quick-icon" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h12"/><path d="m12 6 6 6-6 6"/></svg></span>
                <span><strong class="d-block mb-1">Pantau disposisi</strong><p class="mb-0">Lihat arahan dan perkembangan tindak lanjut.</p></span>
            </a>
        </div>
    </div>
@endsection
