
@extends('konsultasi.layout')

@section('title', 'Tambah Konsultasi')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Tambah Konsultasi</h3>
    <p class="text-muted">Isi data konsultasi pasien.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('konsultasi.store') }}" method="POST">
            @csrf

            @include('konsultasi._form')

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>
            <a href="{{ route('konsultasi.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
