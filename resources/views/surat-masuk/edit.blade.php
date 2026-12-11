@extends('layouts.app')

@section('title', 'Edit Surat Masuk')

@section('content')
    <div class="mb-3">
        <a class="text-decoration-none" href="{{ route('surat-masuk.index') }}">&larr; Kembali ke Surat Masuk</a>
        <h1 class="h3 mt-2">Edit Surat Masuk</h1>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('surat-masuk.update', $suratMasuk) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('surat-masuk._form', ['suratMasuk' => $suratMasuk])
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                    <a class="btn btn-outline-secondary" href="{{ route('surat-masuk.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
