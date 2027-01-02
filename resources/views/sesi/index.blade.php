<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-bold">Sesi Pertemuan Posyandu</h2>
    </x-slot>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="d-flex justify-content-between mb-3">
            <h4>Daftar Sesi Pertemuan</h4>
            <a href="{{ route('sesi-pertemuan.create') }}" class="btn btn-primary">
                + Tambah Sesi
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Sesi</th>
                            <th>Tanggal</th>
                            <th>Jenis Pemeriksaan</th>
                            <th>Status</th>
                            <th>Dibuat Oleh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sesis as $key => $sesi)
                            <tr>
                                <td>{{ $sesis->firstItem() + $key }}</td>
                                <td>{{ $sesi->nama_sesi }}</td>
                                <td>{{ $sesi->tanggal_pertemuan->format('d-m-Y') }}</td>
                                <td>{{ str_replace('_', ' ', ucfirst($sesi->jenis_pemeriksaan)) }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ ucfirst($sesi->status_sesi) }}
                                    </span>
                                </td>
                                <td>{{ $sesi->pembuat->name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('sesi-pertemuan.edit', $sesi) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('sesi-pertemuan.destroy', $sesi) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus sesi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada sesi pertemuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $sesis->links() }}</div>
    </div>
</x-app-layout>