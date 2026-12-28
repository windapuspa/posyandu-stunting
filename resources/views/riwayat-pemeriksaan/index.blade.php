
@extends('konsultasi.layout')

@section('title', 'Riwayat Pemeriksaan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Riwayat Pemeriksaan</h3>
        <p class="text-muted mb-0">Daftar hasil pemeriksaan ibu hamil dan balita.</p>
    </div>

    <a href="{{ route('bidan.dashboard') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

{{-- Riwayat Ibu Hamil --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Riwayat Pemeriksaan Ibu Hamil</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Ibu</th>
                        <th>Usia Kehamilan</th>
                        <th>Berat Badan</th>
                        <th>Tekanan Darah</th>
                        <th>Status Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatIbu as $item)
                        <tr>
                            <td>{{ $item->tanggal_pemeriksaan }}</td>
                            <td>{{ $item->ibu->nama ?? '-' }}</td>
                            <td>{{ $item->usia_kehamilan ?? '-' }}</td>
                            <td>{{ $item->berat_badan ?? '-' }}</td>
                            <td>{{ $item->tekanan_darah ?? '-' }}</td>
                            <td>{{ $item->status_review ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada riwayat pemeriksaan ibu hamil.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Riwayat Balita --}}
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Riwayat Pemeriksaan Balita</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Balita</th>
                        <th>Berat Badan</th>
                        <th>Tinggi Badan</th>
                        <th>Status Stunting</th>
                        <th>Status Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatBalita as $item)
                        <tr>
                            <td>{{ $item->tanggal_pemeriksaan }}</td>
                            <td>{{ $item->balita->nama ?? '-' }}</td>
                            <td>{{ $item->berat_badan ?? '-' }}</td>
                            <td>{{ $item->tinggi_badan ?? '-' }}</td>
                            <td>{{ $item->status_stunting ?? '-' }}</td>
                            <td>{{ $item->status_review ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada riwayat pemeriksaan balita.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
