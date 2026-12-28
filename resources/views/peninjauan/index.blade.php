
@extends('konsultasi.layout')

@section('title', 'Peninjauan Pemeriksaan')

@section('content')

<h1 class="h4 mb-3">Menunggu Peninjauan</h1>

{{-- Notifikasi berhasil --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Tabel Pemeriksaan Ibu Hamil --}}
<h2 class="h5">Ibu hamil</h2>

<table class="table table-bordered bg-white mb-4">
    <tr>
        <th>Tanggal</th>
        <th>Nama</th>
        <th>Usia kehamilan</th>
        <th>BB (kg)</th>
        <th>LILA (cm)</th>
        <th>Tensi</th>
        <th>Hb</th>
        <th>Aksi</th>
    </tr>

    @forelse ($pemeriksaanIbu as $p)
        <tr>
            <td>
                {{ \Carbon\Carbon::parse($p->tanggal_pemeriksaan)->format('d-m-Y') }}
            </td>
            <td>{{ $p->ibu?->nama ?? '-' }}</td>
            <td>{{ $p->usia_kehamilan }} minggu</td>
            <td>{{ $p->berat_badan }}</td>
            <td>{{ $p->lila }}</td>
            <td>{{ $p->tekanan_darah }}</td>
            <td>{{ $p->hb }}</td>
            <td>
                <a href="{{ route('peninjauan.create', ['ibu', $p->id]) }}"
                   class="btn btn-sm btn-primary">
                    Tinjau
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center text-muted">
                Tidak ada data.
            </td>
        </tr>
    @endforelse
</table>


{{-- Tabel Pemeriksaan Balita --}}
<h2 class="h5">Balita</h2>

<table class="table table-bordered bg-white">
    <tr>
        <th>Tanggal</th>
        <th>Nama</th>
        <th>BB (kg)</th>
        <th>TB (cm)</th>
        <th>Z-score TB/U</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @forelse ($pemeriksaanBalita as $p)
        <tr>
            <td>
                {{ \Carbon\Carbon::parse($p->tanggal_pemeriksaan)->format('d-m-Y') }}
            </td>
            <td>{{ $p->balita?->nama ?? '-' }}</td>
            <td>{{ $p->berat_badan }}</td>
            <td>{{ $p->tinggi_badan }}</td>
            <td>{{ $p->z_score_tb_u }}</td>
            <td>{{ $p->status_stunting }}</td>
            <td>
                <a href="{{ route('peninjauan.create', ['balita', $p->id]) }}"
                   class="btn btn-sm btn-primary">
                    Tinjau
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center text-muted">
                Tidak ada data.
            </td>
        </tr>
    @endforelse
</table>

@endsection
