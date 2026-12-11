@extends('layouts.app')

@section('title', 'Buku Agenda')

@section('content')
    <div class="mb-3">
        <h1 class="h3 mb-1">Buku Agenda Surat</h1>
        <p class="text-secondary mb-0">Gabungan surat masuk dan surat keluar.</p>
    </div>

    <form class="card card-body border-0 shadow-sm mb-3" method="GET" action="{{ route('agenda.index') }}">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-lg-5">
                <label class="form-label" for="q">Kata kunci</label>
                <input class="form-control" id="q" name="q" value="{{ $filters['q'] }}" placeholder="Nomor, pengirim, tujuan, atau perihal">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label" for="tahun">Tahun</label>
                <input class="form-control" id="tahun" type="number" min="1900" max="2100" name="tahun" value="{{ $filters['tahun'] }}">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label" for="bulan">Bulan</label>
                <select class="form-select" id="bulan" name="bulan">
                    <option value="">Semua bulan</option>
                    @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $index => $namaBulan)
                        <option value="{{ $index + 1 }}" @selected((string) $filters['bulan'] === (string) ($index + 1))>
                            {{ $namaBulan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-3 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit">Cari</button>
                <a class="btn btn-outline-secondary" href="{{ route('agenda.index') }}">Reset</a>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Jenis</th>
                            <th>Nomor agenda</th>
                            <th>Nomor surat</th>
                            <th>Tanggal agenda</th>
                            <th>Pengirim / tujuan</th>
                            <th>Perihal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($agenda as $item)
                            <tr>
                                <td>
                                    <span class="badge {{ $item->jenis === 'surat_masuk' ? 'text-bg-primary' : 'text-bg-info' }}">
                                        {{ $item->jenis === 'surat_masuk' ? 'Surat masuk' : 'Surat keluar' }}
                                    </span>
                                </td>
                                <td>{{ $item->nomor_agenda }}</td>
                                <td>{{ $item->nomor_surat }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal_agenda)->format('d-m-Y') }}</td>
                                <td>{{ $item->pihak }}</td>
                                <td>{{ $item->perihal }}</td>
                            </tr>
                        @empty
                            <tr><td class="text-center text-secondary py-4" colspan="6">Tidak ada surat yang sesuai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($agenda->hasPages())
            <div class="card-footer bg-white">{{ $agenda->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
