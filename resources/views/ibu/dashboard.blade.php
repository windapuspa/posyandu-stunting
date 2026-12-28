<title>Dashboard Ibu</title>

<x-app-layout>
    <div class="container py-4">
        <h3 class="fw-bold">Dashboard Ibu</h3>
        <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>

        <div class="row g-3 mt-3">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5>Profil Ibu</h5>
                        <p class="text-muted">Melihat informasi profil.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5>Data Balita</h5>
                        <p class="text-muted">Melihat data balita yang terdaftar.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5>Riwayat Pemeriksaan</h5>
                        <p class="text-muted">Melihat hasil pemeriksaan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

