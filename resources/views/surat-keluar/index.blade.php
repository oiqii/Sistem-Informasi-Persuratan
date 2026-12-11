@extends('layouts.app')

@section('title', 'Surat Keluar')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Surat Keluar</h1>
            <p class="text-secondary mb-0">Daftar surat keluar yang tercatat.</p>
        </div>
        @if (in_array(auth()->user()->role, ['admin', 'staff'], true))
            <a class="btn btn-primary" href="{{ route('surat-keluar.create') }}">Catat Surat Keluar</a>
        @endif
    </div>

    <form class="card card-body border-0 shadow-sm mb-3" method="GET" action="{{ route('surat-keluar.index') }}">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md">
                <label class="form-label" for="surat-keluar-search">Cari surat</label>
                <input class="form-control" id="surat-keluar-search" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Nomor agenda, nomor surat, tujuan, atau perihal">
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button class="btn btn-primary" type="submit">Cari</button>
                @if ($filters['q'] !== '')
                    <a class="btn btn-outline-secondary" href="{{ route('surat-keluar.index') }}">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($filters['q'] !== '')
                <div class="px-3 pt-3 small text-secondary">Hasil pencarian untuk <strong>{{ $filters['q'] }}</strong>: {{ $suratKeluar->total() }} surat</div>
            @endif
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Agenda / nomor surat</th>
                            <th>Tanggal surat</th>
                            <th>Tujuan</th>
                            <th>Perihal</th>
                            <th>Berkas</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suratKeluar as $surat)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $surat->nomor_agenda }}</div>
                                    <div class="small text-secondary">{{ $surat->nomor_surat }}</div>
                                </td>
                                <td>{{ $surat->tanggal_surat->format('d-m-Y') }}</td>
                                <td>{{ $surat->tujuan }}</td>
                                <td>{{ $surat->perihal }}</td>
                                <td>
                                    @if ($surat->file_surat)
                                        <a href="{{ asset('storage/'.$surat->file_surat) }}" target="_blank" rel="noopener">Preview</a>
                                        <span class="text-secondary">/</span>
                                        <a href="{{ asset('storage/'.$surat->file_surat) }}" download>Unduh</a>
                                    @else
                                        <span class="text-secondary">-</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('surat-keluar.show', $surat) }}">Detail</a>
                                    @if (in_array(auth()->user()->role, ['admin', 'staff'], true))
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('surat-keluar.edit', $surat) }}">Edit</a>
                                        <form class="d-inline" method="POST" action="{{ route('surat-keluar.destroy', $surat) }}" onsubmit="return confirm('Hapus surat keluar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="text-center text-secondary py-4" colspan="6">{{ $filters['q'] !== '' ? 'Tidak ada surat yang cocok dengan pencarian.' : 'Belum ada surat keluar.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($suratKeluar->hasPages())
            <div class="card-footer bg-white">{{ $suratKeluar->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
