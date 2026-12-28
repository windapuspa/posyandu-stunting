<title>Dashboard Kader</title>

<x-app-layout>
    <div class="container py-4">
        <h3 class="fw-bold">Dashboard Kader</h3>
        <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>

        <div class="row g-3 mt-3">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5>Data Ibu</h5>
                        <p class="text-muted">Mengelola data ibu.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5>Data Balita</h5>
                        <p class="text-muted">Mengelola data balita.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5>Pemeriksaan</h5>
                        <p class="text-muted">Mengelola pemeriksaan Posyandu.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

