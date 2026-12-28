<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold">Hasil Skrining Stunting</h2>
    </x-slot>

    <div class="container py-4">

        <h4 class="mb-3">Ringkasan Hasil Pemeriksaan Balita</h4>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-primary">
                    <div class="card-body">
                        <h6>Total Pemeriksaan</h6>
                        <h2>{{ $total }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-success">
                    <div class="card-body">
                        <h6>Normal</h6>
                        <h2 class="text-success">{{ $normal }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-warning">
                    <div class="card-body">
                        <h6>Stunting Sedang</h6>
                        <h2 class="text-warning">{{ $sedang }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-danger">
                    <div class="card-body">
                        <h6>Stunting Berat</h6>
                        <h2 class="text-danger">{{ $berat }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between mb-3">
                    <h5>Daftar Hasil Skrining</h5>

                    <a href="{{ route('pemeriksaan-balita.index') }}"
                       class="btn btn-primary btn-sm">
                        Kembali ke Pemeriksaan
                    </a>
                </div>

                <form method="GET" class="mb-3">
                    <select name="status"
                            class="form-select"
                            onchange="this.form.submit()">

                        <option value="">Semua Status</option>

                        <option value="Normal"
                            @selected(request('status') == 'Normal')>
                            Normal
                        </option>

                        <option value="Stunting Sedang"
                            @selected(request('status') == 'Stunting Sedang')>
                            Stunting Sedang
                        </option>

                        <option value="Stunting Berat"
                            @selected(request('status') == 'Stunting Berat')>
                            Stunting Berat
                        </option>
                    </select>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Balita</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Pemeriksaan</th>
                                <th>Tinggi Badan</th>
                                <th>Z-Score TB/U</th>
                                <th>Hasil Skrining</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($pemeriksaans as $i => $p)
                                <tr>
                                    <td>{{ $pemeriksaans->firstItem() + $i }}</td>
                                    <td>{{ $p->balita->nama ?? '-' }}</td>
                                    <td>
                                        {{ ($p->balita->jenis_kelamin ?? '') == 'L'
                                            ? 'Laki-laki' : 'Perempuan' }}
                                    </td>
                                    <td>
                                        {{ $p->tanggal_pemeriksaan->format('d-m-Y') }}
                                    </td>
                                    <td>{{ $p->tinggi_badan }} cm</td>
                                    <td>{{ $p->z_score_tb_u }} SD</td>
                                    <td>
                                        @if($p->status_stunting == 'Normal')
                                            <span class="badge bg-success">Normal</span>
                                        @elseif($p->status_stunting == 'Stunting Sedang')
                                            <span class="badge bg-warning text-dark">
                                                Stunting Sedang
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Stunting Berat
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada hasil skrining stunting.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $pemeriksaans->links() }}

            </div>
        </div>

        <div class="alert alert-info mt-3">
            <strong>Informasi:</strong>
            Hasil ini merupakan skrining berdasarkan indikator TB/U.
            Hasil perlu ditinjau tenaga kesehatan dan bukan diagnosis
            medis secara mandiri.
        </div>
    </div>
</x-app-layout>