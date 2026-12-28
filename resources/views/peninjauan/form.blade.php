@extends('konsultasi.layout')
@section('title', 'Tinjau Pemeriksaan')

@section('content')
<h1 class="h4 mb-3">
    Tinjau: {{ $jenis === 'ibu' ? $pemeriksaan->ibu?->nama : $pemeriksaan->balita?->nama }}
</h1>

<form method="POST" action="{{ route('peninjauan.store', [$jenis, $pemeriksaan->id]) }}">
    @csrf
    @foreach (['keluhan' => 'Keluhan', 'hasil_konsultasi' => 'Hasil konsultasi', 'arahan' => 'Arahan', 'tindak_lanjut' => 'Tindak lanjut'] as $name => $label)
        <div class="mb-3">
            <label for="{{ $name }}" class="form-label">{{ $label }}</label>
            <textarea id="{{ $name }}" name="{{ $name }}" class="form-control @error($name) is-invalid @enderror">{{ old($name) }}</textarea>
            @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    @endforeach
    <button class="btn btn-primary">Simpan peninjauan</button>
    <a href="{{ route('peninjauan.index') }}" class="btn btn-outline-secondary">Batal</a>
</form>
@endsection
