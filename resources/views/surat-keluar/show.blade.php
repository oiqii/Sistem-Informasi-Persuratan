@extends('layouts.app')

@section('title', 'Detail Surat Keluar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a class="text-decoration-none" href="{{ route('surat-keluar.index') }}">&larr; Kembali ke daftar</a>
            <h1 class="h3 mt-2">Detail Surat Keluar</h1>
        </div>
        @if (in_array(auth()->user()->role, ['admin', 'staff'], true))
            <a class="btn btn-primary" href="{{ route('surat-keluar.edit', $suratKeluar) }}">Edit</a>
        @endif
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nomor agenda</dt><dd class="col-sm-9">{{ $suratKeluar->nomor_agenda }}</dd>
                <dt class="col-sm-3">Nomor surat</dt><dd class="col-sm-9">{{ $suratKeluar->nomor_surat }}</dd>
                <dt class="col-sm-3">Tanggal surat</dt><dd class="col-sm-9">{{ $suratKeluar->tanggal_surat->format('d-m-Y') }}</dd>
                <dt class="col-sm-3">Tujuan</dt><dd class="col-sm-9">{{ $suratKeluar->tujuan }}</dd>
                <dt class="col-sm-3">Perihal</dt><dd class="col-sm-9">{{ $suratKeluar->perihal }}</dd>
                <dt class="col-sm-3">Dicatat oleh</dt><dd class="col-sm-9">{{ $suratKeluar->user?->name ?? '-' }}</dd>
                <dt class="col-sm-3">Berkas</dt>
                <dd class="col-sm-9">
                    @if ($suratKeluar->file_surat)
                        <a href="{{ asset('storage/'.$suratKeluar->file_surat) }}" target="_blank" rel="noopener">Preview</a>
                        <span class="text-secondary">|</span>
                        <a href="{{ asset('storage/'.$suratKeluar->file_surat) }}" download>Unduh</a>
                    @else
                        -
                    @endif
                </dd>
            </dl>
        </div>
    </div>
@endsection
