
<title>Dashboard Bidan</title>

<x-app-layout>
    <div class="container py-4">
        <h3 class="fw-bold">Dashboard Bidan</h3>
        <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>

        <div class="row g-3 mt-3">

            <!-- Review Pemeriksaan -->
            <div class="col-md-4">
                <a href="{{ route('peninjauan.index') }}" class="text-decoration-none text-dark">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5>Review Pemeriksaan</h5>
                            <p class="text-muted mb-0">
                                Meninjau hasil pemeriksaan ibu dan balita.
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Konsultasi -->
            <div class="col-md-4">
                <a href="{{ route('konsultasi.index') }}" class="text-decoration-none text-dark">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5>Konsultasi</h5>
                            <p class="text-muted mb-0">
                                Mengelola konsultasi kesehatan.
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Riwayat Pemeriksaan -->
            <div class="col-md-4">
                <a href="{{ route('riwayat-pemeriksaan.index') }}"
                class="text-decoration-none text-dark d-block">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5>Riwayat Pemeriksaan</h5>
                            <p class="text-muted mb-0">
                                Melihat riwayat pemeriksaan ibu hamil dan balita.
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Monitoring Perkembangan Balita -->
            <div class="col-md-4">
                <a href="{{ route('monitoring-balita.index') }}"
                class="text-decoration-none text-dark d-block">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5>Monitoring Perkembangan Balita</h5>
                            <p class="text-muted mb-0">
                                Memantau perkembangan berat dan tinggi badan balita.
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Grafik dan Laporan -->
            <div class="col-md-4">
                <a href="{{ route('grafik-laporan.index') }}"
                class="text-decoration-none text-dark d-block">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5>Grafik dan Laporan</h5>
                            <p class="text-muted mb-0">
                                Melihat grafik perkembangan balita dan laporan pemeriksaan.
                            </p>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
