<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold">Pemeriksaan Balita</h2>
    </x-slot>

    <div class="container py-4">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Daftar Pemeriksaan Balita</h4>

            <a href="{{ route('pemeriksaan-balita.create') }}"
               class="btn btn-primary">
                + Tambah Pemeriksaan
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Balita</th>
                            <th>Tanggal Pemeriksaan</th>
                            <th>Berat Badan</th>
                            <th>Tinggi Badan</th>
                            <th>Lingkar Lengan</th>
                            <th>Lingkar Kepala</th>
                            <th>Z-Score TB/U</th>
                            <th>Status Stunting</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pemeriksaans as $i => $p)
                            <tr>
                                <td>{{ $pemeriksaans->firstItem() + $i }}</td>
                                <td>{{ $p->balita->nama ?? '-' }}</td>
                                <td>{{ $p->tanggal_pemeriksaan->format('d-m-Y') }}</td>
                                <td>{{ $p->berat_badan }} kg</td>
                                <td>{{ $p->tinggi_badan }} cm</td>
                                <td>{{ $p->lingkar_lengan }} cm</td>
                                <td>{{ $p->lingkar_kepala }} cm</td>
                                <td>{{ $p->z_score_tb_u }}</td>
                                <td>{{ $p->status_stunting }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-3">
                                    Belum ada data pemeriksaan balita.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $pemeriksaans->links() }}
        </div>
    </div>
</x-app-layout>
