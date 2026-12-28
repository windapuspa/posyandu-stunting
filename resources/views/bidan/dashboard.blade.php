<title>Dashboard Bidan</title>

<x-app-layout>
    <div class="container py-4">
        <h3 class="fw-bold">Dashboard Bidan</h3>
        <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>

        <div class="row g-3 mt-3">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5>Review Pemeriksaan</h5>
                        <p class="text-muted">Meninjau hasil pemeriksaan ibu dan balita.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5>Konsultasi</h5>
                        <p class="text-muted">Mengelola konsultasi kesehatan.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5>Riwayat Pemeriksaan</h5>
                        <p class="text-muted">Melihat riwayat pemeriksaan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
