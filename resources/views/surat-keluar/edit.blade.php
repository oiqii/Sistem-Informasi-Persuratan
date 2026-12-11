@extends('layouts.app')

@section('title', 'Edit Surat Keluar')

@section('content')
    <div class="mb-3">
        <a class="text-decoration-none" href="{{ route('surat-keluar.index') }}">&larr; Kembali ke Surat Keluar</a>
        <h1 class="h3 mt-2">Edit Surat Keluar</h1>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('surat-keluar.update', $suratKeluar) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('surat-keluar._form', ['suratKeluar' => $suratKeluar])
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                    <a class="btn btn-outline-secondary" href="{{ route('surat-keluar.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
