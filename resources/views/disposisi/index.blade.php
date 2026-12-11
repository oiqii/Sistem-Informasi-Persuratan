@extends('layouts.app')

@section('title', 'Disposisi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">Disposisi</h1>
            <p class="text-secondary mb-0">
                @if ($role === 'staff')
                    Daftar disposisi yang ditujukan kepada Anda.
                @else
                    Daftar dan tindak lanjut disposisi surat masuk.
                @endif
            </p>
        </div>
        @if (in_array($role, ['admin', 'pimpinan'], true))
            <a class="btn btn-primary" href="{{ route('disposisi.create') }}">Buat Disposisi</a>
        @endif
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Surat masuk</th>
                            <th>Dari / kepada</th>
                            <th>Instruksi</th>
                            <th>Batas waktu</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($disposisi as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->suratMasuk->nomor_agenda }}</div>
                                    <div class="small text-secondary">{{ $item->suratMasuk->nomor_surat }}</div>
                                </td>
                                <td>
                                    <div>{{ $item->dariUser->name }}</div>
                                    <div class="small text-secondary">Kepada: {{ $item->kepadaUser->name }}</div>
                                </td>
                                <td class="text-break">{{ $item->instruksi }}</td>
                                <td>{{ $item->batas_waktu->format('d-m-Y') }}</td>
                                <td>
                                    @if ($role === 'staff')
                                        <form class="d-flex gap-2" method="POST" action="{{ route('disposisi.update-status', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select class="form-select form-select-sm" name="status_tindak_lanjut" aria-label="Status tindak lanjut">
                                                @foreach (['pending' => 'Pending', 'proses' => 'Proses', 'selesai' => 'Selesai'] as $value => $label)
                                                    <option value="{{ $value }}" @selected($item->status_tindak_lanjut === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button class="btn btn-sm btn-outline-primary" type="submit">Simpan</button>
                                        </form>
                                    @else
                                        <span class="badge {{ ['pending' => 'text-bg-warning', 'proses' => 'text-bg-info', 'selesai' => 'text-bg-success'][$item->status_tindak_lanjut] }}">
                                            {{ ucfirst($item->status_tindak_lanjut) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('disposisi.show', $item) }}">Detail</a>
                                    @if (in_array($role, ['admin', 'pimpinan'], true))
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('disposisi.edit', $item) }}">Edit</a>
                                    @endif
                                    @if ($role === 'admin')
                                        <form class="d-inline" method="POST" action="{{ route('disposisi.destroy', $item) }}" onsubmit="return confirm('Hapus disposisi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td class="text-center text-secondary py-4" colspan="6">Belum ada disposisi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($disposisi->hasPages())
            <div class="card-footer bg-white">{{ $disposisi->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
