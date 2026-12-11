@extends('layouts.app')

@section('title', 'Buat Disposisi')

@section('content')
    <div class="mb-3">
        <a class="text-decoration-none" href="{{ route('disposisi.index') }}">&larr; Kembali ke Disposisi</a>
        <h1 class="h3 mt-2">Buat Disposisi</h1>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('disposisi.store') }}">
                @csrf
                @include('disposisi._form', ['disposisi' => null])
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary" type="submit">Kirim Disposisi</button>
                    <a class="btn btn-outline-secondary" href="{{ route('disposisi.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
