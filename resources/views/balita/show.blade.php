
<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 fw-semibold text-dark mb-0">
            Detail Data Balita
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h5 class="mb-4">Informasi Balita</h5>

                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama Balita</th>
                            <td>{{ $balita->nama }}</td>
                        </tr>
                        <tr>
                            <th>NIK</th>
                            <td>{{ $balita->nik ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>
                                {{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>{{ $balita->tanggal_lahir }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $balita->alamat }}</td>
                        </tr>
                    </table>

                    <h5 class="mt-4 mb-3">Informasi Ibu</h5>

                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama Ibu</th>
                            <td>{{ $balita->ibu?->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>NIK Ibu</th>
                            <td>{{ $balita->ibu?->nik ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nomor HP Ibu</th>
                            <td>{{ $balita->ibu?->no_hp ?? '-' }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('balita.index') }}"
                        class="btn btn-secondary mt-3">
                        Kembali
                    </a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
