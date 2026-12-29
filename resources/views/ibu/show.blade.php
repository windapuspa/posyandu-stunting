```blade
<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-semibold text-dark mb-0">
            Detail Data Ibu
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Informasi Ibu</h5>

                    <table class="table table-bordered">
                        <tr>
                            <th>Nama</th>
                            <td>{{ $ibu->nama }}</td>
                        </tr>
                        <tr>
                            <th>NIK</th>
                            <td>{{ $ibu->nik }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>{{ $ibu->tanggal_lahir }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $ibu->alamat }}</td>
                        </tr>
                        <tr>
                            <th>No. HP</th>
                            <td>{{ $ibu->no_hp }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal HPT</th>
                            <td>{{ $ibu->tanggal_hpt ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status Kehamilan</th>
                            <td>{{ $ibu->status_kehamilan ? 'Hamil' : 'Tidak Hamil' }}</td>
                        </tr>
                    </table>

                    <h5 class="mt-4">Data Balita</h5>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Balita</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Lahir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ibu->balitas as $balita)
                                <tr>
                                    <td>{{ $balita->nama }}</td>
                                    <td>{{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td>{{ $balita->tanggal_lahir }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        Belum ada data balita.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <a href="{{ route('ibu.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
```
