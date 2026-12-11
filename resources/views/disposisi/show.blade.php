@extends('layouts.app')

@section('title', 'Detail Disposisi')

@section('content')
    <div class="mb-3">
        <a class="text-decoration-none" href="{{ route('disposisi.index') }}">&larr; Kembali ke Disposisi</a>
        <h1 class="h3 mt-2">Detail Disposisi</h1>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nomor agenda</dt><dd class="col-sm-9">{{ $disposisi->suratMasuk->nomor_agenda }}</dd>
                <dt class="col-sm-3">Nomor surat</dt><dd class="col-sm-9">{{ $disposisi->suratMasuk->nomor_surat }}</dd>
                <dt class="col-sm-3">Dari</dt><dd class="col-sm-9">{{ $disposisi->dariUser->name }}</dd>
                <dt class="col-sm-3">Kepada</dt><dd class="col-sm-9">{{ $disposisi->kepadaUser->name }}</dd>
                <dt class="col-sm-3">Instruksi</dt><dd class="col-sm-9">{{ $disposisi->instruksi }}</dd>
                <dt class="col-sm-3">Batas waktu</dt><dd class="col-sm-9">{{ $disposisi->batas_waktu->format('d-m-Y') }}</dd>
                <dt class="col-sm-3">Status tindak lanjut</dt><dd class="col-sm-9">{{ ucfirst($disposisi->status_tindak_lanjut) }}</dd>
            </dl>
        </div>
    </div>
@endsection
