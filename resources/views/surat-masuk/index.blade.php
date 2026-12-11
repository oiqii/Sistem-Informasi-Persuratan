@extends('layouts.app')

@section('title', 'Surat Masuk')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Surat Masuk</h1>
            <p class="text-secondary mb-0">Daftar surat masuk yang tercatat.</p>
        </div>
        @if (in_array(auth()->user()->role, ['admin', 'staff'], true))
            <a class="btn btn-primary" href="{{ route('surat-masuk.create') }}">Catat Surat Masuk</a>
        @endif
    </div>

    <form class="card card-body border-0 shadow-sm mb-3" method="GET" action="{{ route('surat-masuk.index') }}">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md">
                <label class="form-label" for="surat-masuk-search">Cari surat</label>
                <input class="form-control" id="surat-masuk-search" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Nomor agenda, nomor surat, pengirim, atau perihal">
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button class="btn btn-primary" type="submit">Cari</button>
                @if ($filters['q'] !== '')
                    <a class="btn btn-outline-secondary" href="{{ route('surat-masuk.index') }}">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($filters['q'] !== '')
                <div class="px-3 pt-3 small text-secondary">Hasil pencarian untuk <strong>{{ $filters['q'] }}</strong>: {{ $suratMasuk->total() }} surat</div>
            @endif
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Agenda / nomor surat</th>
                            <th>Tanggal</th>
                            <th>Pengirim</th>
                            <th>Perihal</th>
                            <th>Status</th>
                            <th>Berkas</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suratMasuk as $surat)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $surat->nomor_agenda }}</div>
                                    <div class="small text-secondary">{{ $surat->nomor_surat }}</div>
                                </td>
                                <td>
                                    <div>{{ $surat->tanggal_surat->format('d-m-Y') }}</div>
                                    <div class="small text-secondary">Diterima {{ $surat->tanggal_diterima->format('d-m-Y') }}</div>
                                </td>
                                <td>{{ $surat->pengirim }}</td>
                                <td>{{ $surat->perihal }}</td>
                                <td>
                                    @if ($surat->status === 'sudah_didisposisi')
                                        <span class="badge text-bg-success">Sudah didisposisi</span>
                                    @else
                                        <span class="badge text-bg-secondary">Belum didisposisi</span>
                                    @endif
                                </td>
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
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('surat-masuk.show', $surat) }}">Detail</a>
                                    @if (in_array(auth()->user()->role, ['admin', 'staff'], true))
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('surat-masuk.edit', $surat) }}">Edit</a>
                                        @if (! $surat->disposisi_count)
                                            <form class="d-inline" method="POST" action="{{ route('surat-masuk.destroy', $surat) }}" onsubmit="return confirm('Hapus surat masuk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="text-center text-secondary py-4" colspan="7">{{ $filters['q'] !== '' ? 'Tidak ada surat yang cocok dengan pencarian.' : 'Belum ada surat masuk.' }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($suratMasuk->hasPages())
            <div class="card-footer bg-white">{{ $suratMasuk->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
