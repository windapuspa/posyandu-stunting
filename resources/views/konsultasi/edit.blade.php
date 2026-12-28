
@extends('konsultasi.layout')

@section('title', 'Edit Konsultasi')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Edit Konsultasi</h3>
    <p class="text-muted">Perbarui data konsultasi pasien.</p>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('konsultasi.update', $konsultasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('konsultasi._form')

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="{{ route('konsultasi.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
