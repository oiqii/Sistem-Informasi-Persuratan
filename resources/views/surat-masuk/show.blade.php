@extends('layouts.app')

@section('title', 'Detail Surat Masuk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a class="text-decoration-none" href="{{ route('surat-masuk.index') }}">&larr; Kembali ke daftar</a>
            <h1 class="h3 mt-2">Detail Surat Masuk</h1>
        </div>
        @if (in_array(auth()->user()->role, ['admin', 'staff'], true))
            <a class="btn btn-primary" href="{{ route('surat-masuk.edit', $suratMasuk) }}">Edit</a>
        @endif
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nomor agenda</dt><dd class="col-sm-9">{{ $suratMasuk->nomor_agenda }}</dd>
                <dt class="col-sm-3">Nomor surat</dt><dd class="col-sm-9">{{ $suratMasuk->nomor_surat }}</dd>
                <dt class="col-sm-3">Tanggal surat</dt><dd class="col-sm-9">{{ $suratMasuk->tanggal_surat->format('d-m-Y') }}</dd>
                <dt class="col-sm-3">Tanggal diterima</dt><dd class="col-sm-9">{{ $suratMasuk->tanggal_diterima->format('d-m-Y') }}</dd>
                <dt class="col-sm-3">Pengirim</dt><dd class="col-sm-9">{{ $suratMasuk->pengirim }}</dd>
                <dt class="col-sm-3">Perihal</dt><dd class="col-sm-9">{{ $suratMasuk->perihal }}</dd>
                <dt class="col-sm-3">Status</dt><dd class="col-sm-9">{{ $suratMasuk->status === 'sudah_didisposisi' ? 'Sudah didisposisi' : 'Belum didisposisi' }}</dd>
                <dt class="col-sm-3">Dicatat oleh</dt><dd class="col-sm-9">{{ $suratMasuk->user?->name ?? '-' }}</dd>
                <dt class="col-sm-3">Berkas</dt>
                <dd class="col-sm-9">
                    @if ($suratMasuk->file_surat)
                        <a href="{{ asset('storage/'.$suratMasuk->file_surat) }}" target="_blank" rel="noopener">Preview</a>
                        <span class="text-secondary">|</span>
                        <a href="{{ asset('storage/'.$suratMasuk->file_surat) }}" download>Unduh</a>
                    @else
                        -
                    @endif
                </dd>
            </dl>
        </div>
    </div>
@endsection
