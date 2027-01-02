<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold">Pemeriksaan Ibu Hamil</h2>
    </x-slot>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Daftar Pemeriksaan</h4>
            <a href="{{ route('pemeriksaan-ibu-hamil.create') }}"
               class="btn btn-primary">+ Tambah Pemeriksaan</a>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Ibu</th>
                            <th>Tanggal</th>
                            <th>Usia Kehamilan</th>
                            <th>Berat Badan</th>
                            <th>LiLA</th>
                            <th>Tekanan Darah</th>
                            <th>HB</th>
                            <th>Status Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pemeriksaans as $i => $p)
                            <tr>
                                <td>{{ $pemeriksaans->firstItem() + $i }}</td>
                                <td>{{ $p->ibu->nama ?? '-' }}</td>
                                <td>{{ $p->tanggal_pemeriksaan->format('d-m-Y') }}</td>
                                <td>{{ $p->usia_kehamilan }} minggu</td>
                                <td>{{ $p->berat_badan }} kg</td>
                                <td>{{ $p->lila }} cm</td>
                                <td>{{ $p->tekanan_darah }}</td>
                                <td>{{ $p->hb }}</td>
                                <td>{{ str_replace('_', ' ', $p->status_review) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">
                                    Belum ada data pemeriksaan ibu hamil.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $pemeriksaans->links() }}</div>
    </div>
</x-app-layout>