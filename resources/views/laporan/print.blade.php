@extends('layouts.app')

@section('title', 'Cetak Laporan Persuratan')

@push('styles')
    <style>
        @media print {
            @page { size: A4 portrait; margin: 18mm; }
            .no-print, .app-navbar, .app-sidebar, .app-offcanvas { display: none !important; }
            .app-content { width: 100% !important; margin: 0 !important; padding: 0 !important; }
            body { background: #fff !important; color: #000 !important; font-size: 12pt; }
            .card { border: 0 !important; box-shadow: none !important; }
            table { break-inside: avoid; }
        }
    </style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">Laporan Persuratan</h1>
            <div>Periode {{ \Illuminate\Support\Carbon::parse($filters['tanggal_awal'])->format('d-m-Y') }} sampai {{ \Illuminate\Support\Carbon::parse($filters['tanggal_akhir'])->format('d-m-Y') }}</div>
        </div>
        <button class="no-print btn btn-primary" type="button" onclick="window.print()">Cetak</button>
    </div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Kategori</th>
                <th>Rincian</th>
                <th class="text-end">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th rowspan="3">Surat masuk</th>
                <td>Total</td>
                <td class="text-end">{{ number_format($summary['surat_masuk']['total']) }}</td>
            </tr>
            <tr>
                <td>Belum didisposisi</td>
                <td class="text-end">{{ number_format($summary['surat_masuk']['belum_didisposisi']) }}</td>
            </tr>
            <tr>
                <td>Sudah didisposisi</td>
                <td class="text-end">{{ number_format($summary['surat_masuk']['sudah_didisposisi']) }}</td>
            </tr>
            <tr>
                <th>Surat keluar</th>
                <td>Total</td>
                <td class="text-end">{{ number_format($summary['surat_keluar']['total']) }}</td>
            </tr>
            <tr>
                <th rowspan="4">Disposisi</th>
                <td>Total</td>
                <td class="text-end">{{ number_format($summary['disposisi']['total']) }}</td>
            </tr>
            <tr>
                <td>Pending</td>
                <td class="text-end">{{ number_format($summary['disposisi']['pending']) }}</td>
            </tr>
            <tr>
                <td>Proses</td>
                <td class="text-end">{{ number_format($summary['disposisi']['proses']) }}</td>
            </tr>
            <tr>
                <td>Selesai</td>
                <td class="text-end">{{ number_format($summary['disposisi']['selesai']) }}</td>
            </tr>
        </tbody>
    </table>
    <p class="small text-secondary mt-4">Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>
@endsection
