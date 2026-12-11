@extends('layouts.app')

@section('title', 'Laporan Persuratan')

@section('content')
    @php
        $chartData = [
            ['label' => 'Surat Masuk', 'value' => $summary['surat_masuk']['total'], 'color' => '#55765d'],
            ['label' => 'Surat Keluar', 'value' => $summary['surat_keluar']['total'], 'color' => '#9a8151'],
            ['label' => 'Disposisi', 'value' => $summary['disposisi']['total'], 'color' => '#718b9b'],
        ];
        $chartMax = max(1, ...array_column($chartData, 'value'));
    @endphp

    <div class="mb-3">
        <h1 class="h3 mb-1">Laporan Persuratan</h1>
        <p class="text-secondary mb-0">Rekap surat dan status disposisi berdasarkan rentang tanggal.</p>
    </div>

    <form class="card card-body border-0 shadow-sm mb-4" method="GET" action="{{ route('laporan.index') }}">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label" for="tanggal_awal">Tanggal awal</label>
                <input class="form-control" id="tanggal_awal" type="date" name="tanggal_awal" value="{{ $filters['tanggal_awal'] }}" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="tanggal_akhir">Tanggal akhir</label>
                <input class="form-control" id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ $filters['tanggal_akhir'] }}" required>
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit">Tampilkan</button>
                <a class="btn btn-outline-secondary" href="{{ route('laporan.cetak', $filters) }}" target="_blank" rel="noopener">Cetak laporan</a>
            </div>
        </div>
    </form>

    <div class="alert alert-light border">
        Periode laporan: <strong>{{ \Illuminate\Support\Carbon::parse($filters['tanggal_awal'])->format('d-m-Y') }}</strong>
        sampai <strong>{{ \Illuminate\Support\Carbon::parse($filters['tanggal_akhir'])->format('d-m-Y') }}</strong>.
        Surat masuk dihitung berdasarkan tanggal diterima, surat keluar berdasarkan tanggal surat, dan disposisi berdasarkan tanggal dibuat.
    </div>

    <div class="row g-3">
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h5">Surat Masuk</h2>
                    <div class="display-6 fw-semibold">{{ number_format($summary['surat_masuk']['total']) }}</div>
                    <hr>
                    <div class="d-flex justify-content-between"><span>Belum didisposisi</span><strong>{{ number_format($summary['surat_masuk']['belum_didisposisi']) }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Sudah didisposisi</span><strong>{{ number_format($summary['surat_masuk']['sudah_didisposisi']) }}</strong></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h5">Surat Keluar</h2>
                    <div class="display-6 fw-semibold">{{ number_format($summary['surat_keluar']['total']) }}</div>
                    <p class="text-secondary mb-0">Jumlah surat keluar pada periode ini.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h5">Disposisi</h2>
                    <div class="display-6 fw-semibold">{{ number_format($summary['disposisi']['total']) }}</div>
                    <hr>
                    <div class="d-flex justify-content-between"><span>Pending</span><strong>{{ number_format($summary['disposisi']['pending']) }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Proses</span><strong>{{ number_format($summary['disposisi']['proses']) }}</strong></div>
                    <div class="d-flex justify-content-between"><span>Selesai</span><strong>{{ number_format($summary['disposisi']['selesai']) }}</strong></div>
                </div>
            </div>
        </div>
    </div>

    <section class="card border-0 shadow-sm mt-4" aria-labelledby="report-chart-title">
        <div class="card-header border-0 pt-3">
            <h2 class="h5 mb-1" id="report-chart-title">Grafik Ringkasan</h2>
            <p class="text-secondary small mb-0">Perbandingan jumlah surat dan disposisi pada periode terpilih.</p>
        </div>
        <div class="card-body">
            @foreach ($chartData as $item)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ $item['label'] }}</span>
                        <strong>{{ number_format($item['value']) }}</strong>
                    </div>
                    <div
                        class="progress"
                        style="height: 12px;"
                        role="progressbar"
                        aria-label="{{ $item['label'] }}"
                        aria-valuemin="0"
                        aria-valuemax="{{ $chartMax }}"
                        aria-valuenow="{{ $item['value'] }}"
                    >
                        <div
                            class="progress-bar"
                            style="width: {{ ($item['value'] / $chartMax) * 100 }}%; background-color: {{ $item['color'] }};"
                        ></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
