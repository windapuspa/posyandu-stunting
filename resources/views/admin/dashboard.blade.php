
<x-app-layout>
    <div class="container py-4">

        <h3 class="fw-bold mb-2">Dashboard Admin</h3>
        <p class="text-muted">
            Selamat datang di Sistem Informasi Posyandu Stunting.
        </p>

        <div class="row g-3 mt-3">

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Total Pengguna</h6>
                        <h3 class="fw-bold">{{ $totalUsers }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Kader</h6>
                        <h3 class="fw-bold">{{ $totalKader }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Bidan</h6>
                        <h3 class="fw-bold">{{ $totalBidan }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Ibu</h6>
                        <h3 class="fw-bold">{{ $totalIbu }}</h3>
                    </div>
                </div>
            </div>

        </div>

        <div class="card shadow-sm border-0 mt-4">
            <div class="card-body">
                <h5 class="fw-bold">Pengelolaan Pengguna</h5>
                <p class="text-muted">
                    Kelola akun pengguna yang terdaftar dalam sistem.
                </p>

                <a href="{{ route('admin.users.index') }}"
                class="btn btn-primary">
                    Kelola Pengguna
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
