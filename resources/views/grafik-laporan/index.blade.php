
@extends('konsultasi.layout')

@section('title', 'Grafik dan Laporan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold">Grafik dan Laporan</h3>
        <p class="text-muted mb-0">
            Rekap hasil pemeriksaan ibu hamil dan balita.
        </p>
    </div>

    <a href="{{ route('bidan.dashboard') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

{{-- Rekap Data --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <p class="text-muted mb-1">Total Balita</p>
                <h3 class="fw-bold">{{ $totalBalita }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <p class="text-muted mb-1">Pemeriksaan Balita</p>
                <h3 class="fw-bold">{{ $totalPemeriksaanBalita }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <p class="text-muted mb-1">Pemeriksaan Ibu Hamil</p>
                <h3 class="fw-bold">{{ $totalPemeriksaanIbu }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- Grafik Perkembangan --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Grafik Perkembangan Balita</h5>
        <canvas id="grafikPerkembangan"></canvas>
    </div>
</div>

{{-- Grafik Status Stunting --}}
<div class="card shadow-sm border-0">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Rekap Status Stunting</h5>
        <canvas id="grafikStunting"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const perkembangan = @json($perkembangan);
    const statusStunting = @json($statusStunting);

    new Chart(document.getElementById('grafikPerkembangan'), {
        type: 'line',
        data: {
            labels: perkembangan.map(item => item.bulan),
            datasets: [
                {
                    label: 'Rata-rata Berat Badan (kg)',
                    data: perkembangan.map(item => item.rata_berat),
                    tension: 0.3
                },
                {
                    label: 'Rata-rata Tinggi Badan (cm)',
                    data: perkembangan.map(item => item.rata_tinggi),
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    new Chart(document.getElementById('grafikStunting'), {
        type: 'bar',
        data: {
            labels: statusStunting.map(item => item.status_stunting ?? 'Belum diketahui'),
            datasets: [{
                label: 'Jumlah Pemeriksaan',
                data: statusStunting.map(item => item.total)
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

@endsection
