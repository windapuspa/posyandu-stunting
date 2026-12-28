
@extends('konsultasi.layout')

@section('title', 'Monitoring Perkembangan Balita')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Monitoring Perkembangan Balita</h3>
        <p class="text-muted mb-0">
            Melihat perkembangan balita berdasarkan hasil pemeriksaan.
        </p>
    </div>

    <a href="{{ route('bidan.dashboard') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

@forelse ($balita as $item)
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="fw-bold">{{ $item->nama }}</h5>
            <p class="text-muted mb-3">
                Riwayat perkembangan hasil pemeriksaan
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Berat Badan</th>
                            <th>Tinggi Badan</th>
                            <th>Lingkar Lengan</th>
                            <th>Lingkar Kepala</th>
                            <th>Status Stunting</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($item->pemeriksaan as $pemeriksaan)
                            <tr>
                                <td>{{ $pemeriksaan->tanggal_pemeriksaan }}</td>
                                <td>{{ $pemeriksaan->berat_badan ?? '-' }}</td>
                                <td>{{ $pemeriksaan->tinggi_badan ?? '-' }}</td>
                                <td>{{ $pemeriksaan->lingkar_lengan ?? '-' }}</td>
                                <td>{{ $pemeriksaan->lingkar_kepala ?? '-' }}</td>
                                <td>{{ $pemeriksaan->status_stunting ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Belum ada data pemeriksaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">
        Belum ada data balita yang tersedia.
    </div>
@endforelse

@endsection
